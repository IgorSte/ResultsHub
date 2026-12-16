import argparse
import json
import re

from general import (
    db,
    notifier_log,
)
from notifiers.email_notifier import EmailNotifier

NOTIFICATIONS_PER_ITERATION = 5

# notifiers registry
PARSERS_REGISTRY = {
    "EmailNotifier": EmailNotifier,
}


def get_notifier_class(name: str):
    return PARSERS_REGISTRY.get(name, None)


def handle_resend_state(n):
    if n["state"] < 9:
        db.update(f"""UPDATE notifications SET "state" = {n['state'] + 1} WHERE "id" = {n["id"]}""", ())
        notifier_log.debug(f"Will do another attempt next time for notificaion {n['id']}")
    elif n["state"] == 9:
        db.update(f"""UPDATE notifications SET "state" = 98 WHERE "id" = {n["id"]}""", ())
        notifier_log.debug(f"Given up sending notificaion {n['id']}")


def split_values(s):
    return [v for v in re.split(r"[,\s]+", s.strip()) if v]


notifier_log.debug("Starting new iteration")

# reading credentials
parser = argparse.ArgumentParser(description="Notifier")
parser.add_argument(
    "--credentials",
    type=str,
    default="",
    help="File with credentials",
)
args = parser.parse_args()

with open(args.credentials, "r", encoding="utf-8") as creds_f:
    credentials = json.load(creds_f)


notifications_list = db.get_all(f"""SELECT * from notifications where state < 98 order by id desc limit {NOTIFICATIONS_PER_ITERATION}""", ())

for current_notification in notifications_list:
    # "state" int default 1, -- 1 - queued, 10 - sending, 98 - faled, 99 - cancelled, 100 - sent

    notification = db.get_one(
        f"""
        SELECT n.*, nr.class_name
        from notifications as n, notifiers as nr
        where n.id = {current_notification['id']} and n.notifier_id = nr.id order by state desc""",
        (),
    )

    notifier_log.debug(f"Processing notification. ID: {notification['id']}, state: {notification['state']}")

    try:
        if notification["state"] >= 1 and notification["state"] < 10:
            state_change_success = db.update(
                f'UPDATE notifications SET "state" = 10 WHERE "id" = {notification["id"]} and "state" >= 1 and "state" < 10 RETURNING id',
                (),
            )
            if not state_change_success:
                continue

            destination_list = split_values(notification["destination"])

            for destination in destination_list:
                notifier_log.debug(f"Sending notification {notification["id"]} to {notification['destination']}")

                notifier_class = get_notifier_class(notification["class_name"])
                notifier_instance = notifier_class(credentials)

                result = notifier_instance.notify(
                    notification["destination"],
                    notification["title"],
                    notification["data"],
                )

                if result:
                    db.update(
                        f"""UPDATE notifications SET
                            "state" = 100,
                            "finish_time" = now()
                        WHERE "id" = {notification["id"]}""",
                        (),
                    )

                    notifier_log.debug(f"Notification {notification["id"]} send succesfully")
                else:
                    notifier_log.debug(f"Notification {notification['id']} was not successful")
                    handle_resend_state(notification)

    except Exception as e:
        notifier_log.debug(f"Exception thrown while processing notification {notification['id']}: {e}")
        handle_resend_state(notification)

notifier_log.info("Done")
