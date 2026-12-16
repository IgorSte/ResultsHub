import html
import os
import re
from datetime import datetime, timezone
from zoneinfo import ZoneInfo

import psycopg2
import requests
from psycopg2.extras import RealDictCursor

import config
from config import (
    CONF_TIMEZONE,
)


class Database:
    def __init__(self, db_name):
        conn_params = {
            "host": config.CONF_DB_HOST,
            "port": config.CONF_DB_PORT,
            "user": config.CONF_DB_USER,
            "password": config.CONF_DB_PASSWORD,
            "database": db_name,
        }

        self._conn = psycopg2.connect(**conn_params)
        self._cursor = self._conn.cursor(cursor_factory=RealDictCursor)

    def query(self, sql, params):
        self._cursor.execute(sql, params)
        result = self._cursor.rowcount
        return result

    def update(self, sql, params):
        self._cursor.execute(sql, params)
        self._conn.commit()
        result = self._cursor.rowcount
        return result

    def insert(self, sql, params, return_id=None):
        self._cursor.execute(sql, params)
        self._conn.commit()

        if return_id:
            if self._cursor.description is not None:
                row = self._cursor.fetchone()
                return row["id"] if row else None
        return None

    def get_all(self, sql, params):
        self._cursor.execute(sql, params)
        result = self._cursor.fetchall()
        return result

    def get_one(self, sql, params):
        self._cursor.execute(sql, params)
        result = self._cursor.fetchone()
        return result

    def insert_results(self, data):
        result_id = self.insert(
            f"""INSERT into "results"
                (
                    "name",
                    "parser_id",
                    "build_id",
                    "scout_base_url",
                    "full_url",
                    "start_time",
                    "duration_sec",
                    "tests_total",
                    "tests_passed",
                    "tests_skipped",
                    "tests_failed",
                    "tests_broken",
                    "is_stored_locally"
                )
            values
                (
                    '{data['name']}',
                    {data['parser_id']},
                    {data['build_id']},
                    '{data['base_url']}',
                    '{data['full_url']}',
                    '{datetime.fromtimestamp(data['start_time'], tz=timezone.utc)}'::timestamptz,
                    {data['duration_sec']},
                    {data['tests_total']},
                    {data['tests_passed']},
                    {data['tests_skipped']},
                    {data['tests_failed']},
                    {data['tests_broken']},
                    {data['is_stored_locally']}
            ) RETURNING id""",
            (),
            True,
        )

        return result_id

    def insert_tests(self, result_id, test):
        self.insert(
            f"""INSERT into "tests"
                (
                    "result_id",
                    "identifier",
                    "name",
                    "description",
                    "script_path",
                    "full_url",
                    "state",
                    "duration_sec"
                )
            values
                (
                    {result_id},
                    '{test['identifier']}',
                    '{test['name']}',
                    '{test['description']}',
                    '{test['script_path']}',
                    '{test['full_url']}',
                    '{test['state']}',
                    {test['duration_sec']}
            )""",
            (),
        )


db = Database(config.CONF_DB_NAME_BOARDS)
db_results = Database(config.CONF_DB_NAME_RESULTS)


class Logger:
    _log_levels = {0: "CRITICAL", 1: "WARNING", 2: "INFO", 3: "DEBUG"}

    def __init__(self, file_path, name):
        self._path = file_path
        self._name = name

        if not os.path.exists(file_path):
            with open(file_path, "a", encoding="utf-8"):
                pass

    def debug(self, message):
        self.write(message, 3)

    def info(self, message):
        self.write(message, 2)

    def warning(self, message):
        self.write(message, 1)

    def crifical(self, message):
        self.write(message, 0)

    # levels: 0 - crifical, 1 - warning, 2 - info, 3 - debug
    def write(self, message, level=2):
        now = datetime.now(ZoneInfo(CONF_TIMEZONE))
        current_time = now.strftime("%Y-%m-%d %H:%M:%S")

        log_line = f"[{current_time}] [{self._name}] [{self._log_levels[level]}] {message}"
        with open(self._path, "a", encoding="utf-8") as log:
            print(log_line)
            log.write(log_line + "\n")


scout_log = Logger("../logs/scout.log", "Scout")
executor_log = Logger("../logs/executor.log", "Executor")
notifier_log = Logger("../logs/notifier.log", "Notifier")


class CachedRequest:
    def __init__(self):
        self.post_cache = {}
        self.get_cache = {}

    def post(self, url, data, headers, timeout):
        if url not in self.post_cache:
            resp = requests.post(url=url, data=data, headers=headers, timeout=timeout)

            self.post_cache[url] = resp
        else:
            resp = self.post_cache[url]

        return resp

    def get(self, url, headers, cookies, timeout):
        if url not in self.get_cache:
            resp = requests.get(
                url=url,
                headers=headers,
                cookies=cookies,
                timeout=timeout,
            )
            self.get_cache[url] = resp
        else:
            resp = self.get_cache[url]

        return resp


cached_request = CachedRequest()


def calculate_passrate(total, passed, skipped):
    passrate = 0
    if total and (total != skipped):
        passrate = round((passed + skipped) / total * 100, 1)
    return passrate


def _get_passrate_color(percent):
    green = [0, 255, 0]
    yellow = [255, 255, 0]
    red = [255, 0, 0]

    if percent >= 90:
        t = (percent - 90) / 10
        r = yellow[0] + (green[0] - yellow[0]) * t
        g = yellow[1] + (green[1] - yellow[1]) * t
        b = yellow[2] + (green[2] - yellow[2]) * t
    elif percent >= 80:
        t = (percent - 80) / 10
        r = red[0] + (yellow[0] - red[0]) * t
        g = red[1] + (yellow[1] - red[1]) * t
        b = red[2] + (yellow[2] - red[2]) * t
    else:
        r = red[0]
        g = red[1]
        b = red[2]

    r = round(r)
    g = round(g)
    b = round(b)

    front_intensity = 0.6
    front_r = round(r * (1 - front_intensity))
    front_g = round(g * (1 - front_intensity))
    front_b = round(b * (1 - front_intensity))

    back_intensity = 0.35
    back_r = round(255 - (255 - r) * back_intensity)
    back_g = round(255 - (255 - g) * back_intensity)
    back_b = round(255 - (255 - b) * back_intensity)

    return (
        f"rgb({front_r}, {front_g}, {front_b})",
        f"rgb({back_r}, {back_g}, {back_b})",
    )


def _format_duration(duration_sec):
    seconds = int(duration_sec or 0)
    minutes, seconds = divmod(seconds, 60)
    hours, minutes = divmod(minutes, 60)
    if hours:
        return f"{hours}h {minutes}m {seconds}s"
    if minutes:
        return f"{minutes}m {seconds}s"
    return f"{seconds}s"


def build_notification_html(board, results_data, passrate, threshold, external_ip):
    """Builds an email-safe HTML body for the pass rate alert notification.

    Table-based layout with inline styles only, so it renders correctly
    in most email clients. Double quotes are used everywhere and dynamic
    values are HTML-escaped, so the result is safe to store in the
    single-quoted SQL string literal.
    """

    def esc(value):
        return html.escape(str(value), quote=True)

    if results_data.get("start_time"):
        start_time = datetime.fromtimestamp(results_data["start_time"]).strftime("%Y-%m-%d %H:%M:%S")
    else:
        start_time = "unknown"
    duration = _format_duration(results_data.get("duration_sec"))

    # failed tests list (top 10)
    failed_tests = [t for t in results_data.get("tests", []) if t.get("state") == 0]
    failed_rows = ""
    for test in failed_tests[:10]:
        test_name = esc(test["name"])
        if test.get("full_url"):
            test_name = f'<a href="{esc(test["full_url"])}" style="color:#1570ef;text-decoration:none;">{test_name}</a>'
        failed_rows += f"""
                  <tr>
                    <td style="padding:8px 12px 8px 0;border-bottom:1px solid #f2f4f7;font-size:13px;color:#344054;">{test_name}</td>
                    <td align="right" style="padding:8px 0;border-bottom:1px solid #f2f4f7;font-size:13px;color:#667085;white-space:nowrap;"
                    >{_format_duration(test.get('duration_sec'))}</td>
                  </tr>"""

    failed_section = ""
    if failed_rows:
        more_note = ""
        if len(failed_tests) > 10:
            more_note = f'<div style="font-size:12px;color:#98a2b3;padding-top:8px;">... and {len(failed_tests) - 10} more failed tests</div>'
        failed_section = f"""
          <tr>
            <td style="padding:8px 32px 24px 32px;">
              <div style="font-size:14px;font-weight:bold;color:#101828;padding-bottom:8px;">Failed tests ({len(failed_tests)})</div>
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0">{failed_rows}
              </table>{more_note}
            </td>
          </tr>"""

    report_button = ""
    if results_data.get("full_url"):
        report_button = f"""
          <tr>
            <td align="center" style="padding:0 32px 32px 32px;">
              <a href="{esc(results_data["full_url"])}"
                style="background-color:#1570ef;color:#ffffff;text-decoration:none;font-size:14px;font-weight:bold;padding:12px 28px;
                border-radius:8px;display:inline-block;"
                >View full report</a>
            </td>
          </tr>"""

    passrate_color_front, passrate_color_back = _get_passrate_color(passrate)

    with open("notifiers/email.html", "r", encoding="utf-8") as f:
        email_html = f.read()

    email_html = email_html.replace("{passrate_color_front}", str(passrate_color_front))
    email_html = email_html.replace("{passrate_color_back}", str(passrate_color_back))
    email_html = email_html.replace("{passrate}", str(passrate))
    email_html = email_html.replace("{threshold}", str(threshold))
    email_html = email_html.replace("{run_name}", esc(board["run_name"]))
    email_html = email_html.replace("{external_ip}", str(external_ip))
    email_html = email_html.replace("{board_id}", str(board["id"]))
    email_html = email_html.replace("{board_name}", esc(board["name"]))
    email_html = email_html.replace("{board_section_name}", esc(board["section_name"]))
    email_html = email_html.replace("{results_data_name}", esc(results_data["name"]))
    email_html = email_html.replace("{start_time}", str(start_time))
    email_html = email_html.replace("{duration}", str(duration))
    email_html = email_html.replace("{passrate_width}", str(max(passrate, 1)))
    email_html = email_html.replace("{tests_total}", str(results_data["tests_total"]))
    email_html = email_html.replace("{tests_passed}", str(results_data["tests_passed"]))
    email_html = email_html.replace("{tests_failed}", str(results_data["tests_failed"]))
    email_html = email_html.replace("{tests_broken}", str(results_data["tests_broken"]))
    email_html = email_html.replace("{tests_skipped}", str(results_data["tests_skipped"]))
    email_html = email_html.replace("{failed_section}", str(failed_section))
    email_html = email_html.replace("{report_button}", str(report_button))

    return email_html


def queue_notification(run_id, results_data, external_ip):
    board = db.get_one(
        f"""SELECT
            b.*, r.name as run_name, r.test_filter as test_filter, s.name as section_name
            from boards as b, sections as s, runs as r
            where r.id = {run_id} and r.section_id = s.id and s.board_id = b.id""",
        (),
    )

    # applying test_filter if it is set
    if board["test_filter"] and len(board["test_filter"]) > 0:
        results_data["tests_total"] = 0
        results_data["tests_passed"] = 0
        results_data["tests_skipped"] = 0
        results_data["tests_failed"] = 0
        results_data["tests_broken"] = 0

        for test in results_data["tests"]:
            if re.search(board["test_filter"], test["name"]) or re.search(board["test_filter"], test["script_path"]):

                results_data["tests_total"] += 1
                if test["state"] == 0:
                    results_data["tests_failed"] += 1
                elif test["state"] == 1:
                    results_data["tests_passed"] += 1
                elif test["state"] == 2:
                    results_data["tests_skipped"] += 1
                elif test["state"] == 3:
                    results_data["tests_broken"] += 1

    # if there are related tests in results (after filtering)
    if results_data["tests_total"]:
        passrate = calculate_passrate(results_data["tests_total"], results_data["tests_passed"], results_data["tests_skipped"])

        if board and board["notifier_enabled"] and passrate <= board["notifier_threshold"]:
            data = build_notification_html(board, results_data, passrate, board["notifier_threshold"], external_ip)

            db.insert(
                f"""INSERT into "notifications"
                    (
                        "run_id",
                        "board_id",
                        "notifier_id",
                        "destination",
                        "title",
                        "data",
                        "start_time"
                    )
                values
                    (
                        {run_id},
                        {board['id']},
                        {board['notifier_id']},
                        '{board['notifier_destination']}',
                        '{board['notifier_title']}',
                        %s,
                        now()
                )""",
                (data,),
            )

            return True
    return False
