import smtplib
from email.message import EmailMessage

from general import (
    notifier_log,
)


class EmailNotifier:
    notifier_id = 1

    def __init__(
        self,
        credentials: dict,
    ):
        self.smtp_server = credentials["email"]["smtp_server"]
        self.smtp_port = credentials["email"]["smtp_port"]
        self.login = credentials["email"]["login"]
        self.password = credentials["email"]["password"]
        self.sender = credentials["email"]["sender"]

    def notify(self, destination, title, data):
        msg = EmailMessage()
        msg["Subject"] = f"[ResultsHub Notificaion] {title}"
        msg["From"] = self.sender
        msg["To"] = destination

        notifier_log.debug(f"Sending mail to {destination}")

        if data.lstrip().startswith("<"):
            # HTML body: plain-text fallback for clients without HTML support
            msg.set_content("ResultsHub notification. Please view this message in an HTML-capable email client.")
            msg.add_alternative(data, subtype="html")
        else:
            msg.set_content(data)

        with smtplib.SMTP_SSL(self.smtp_server, self.smtp_port, timeout=30) as server:
            server.login(self.login, self.password)
            server.send_message(msg)
            notifier_log.debug(f"Mail sent {destination}")
            return True

        return False
