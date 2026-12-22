# ResultsHub

**See your automation health at one page.**

ResultsHub is a self-hosted hub for test automation results. It collects automation
results from external sources and can also execute automation itself, storing the
results in one place with dashboards, trends and drill-down reports.

Currently supported:

- **Collecting results** from [Allure TestOps](https://qameta.io/) (via the Scout service)
- **Executing automation** locally and storing the results as Allure reports (via the Executor service)
- **Email notifications** when a run's pass rate drops to or below a configurable threshold (via the Notifier service)

Additional parsers (GitLab, Jenkins) are in progress.

## The UI
![A dashboard example](/docs/screen_01.jpeg?raw=true "A dashboard example")

<table>
    <tr>
        <td align="center">
            <a href="docs/screen_02.jpeg?raw=true" target="_blank"><img src="docs/screen_02_tile.jpeg" alt="Trend view" width="500"></a><br>
            <sub>Trend view</sub>
        </td>
        <td align="center">
            <a href="docs/screen_03.jpeg?raw=true" target="_blank"><img src="docs/screen_03_tile.jpeg" alt="Run history" width="500"></a><br>
            <sub>Run history</sub>
        </td>
    </tr>
    <tr>
        <td align="center">
            <a href="docs/screen_05.jpeg?raw=true" target="_blank"><img src="docs/screen_05_tile.jpeg" alt="Run edit modal" width="500"></a><br>
            <sub>Run edit modal</sub>
        </td>
        <td align="center">
            <a href="docs/screen_06.jpeg?raw=true" target="_blank"><img src="docs/screen_06_tile.jpeg" alt="Board edit modal" width="500"></a><br>
            <sub>Board edit modal</sub>
        </td>
    </tr>
    <tr>
        <td align="center">
            <a href="docs/screen_07.jpeg?raw=true" target="_blank"><img src="docs/screen_07_tile.jpeg" alt="Menu view" width="500"></a><br>
            <sub>Menu view</sub>
        </td>
        <td align="center">
            <a href="docs/screen_08.jpeg?raw=true" target="_blank"><img src="docs/screen_08_tile.jpeg" alt="Sets view" width="500"></a><br>
            <sub>Sets view</sub>
        </td>
    </tr>
</table>


## Architecture

ResultsHub consists of three parts:

| Component | Tech | Description |
|---|---|---|
| Web UI | PHP, Bootstrap, Chart.js, jQuery | Boards with runs, charts, machines and test sets management, embedded Allure reports |
| Background services | Python 3.14 (Poetry) | `scout.py` pulls results from external sources, `executor.py` runs automation on registered machines and processes results, `notifier.py` sends notification emails |
| Database | PostgreSQL | Two databases: `boards` (configuration: projects, boards, runs, machines, sets, executors, notifiers) and `results` (results, tests, associations) |

```
External sources ──▶ scout.py ──┐
                                ├──▶ PostgreSQL ──▶ Web UI (boards, charts, reports)
machines ──▶ executor.py ───────┘        + static Allure reports in results/

pass rate alerts (queued in DB) ──▶ notifier.py ──▶ email via SMTP
```

### Repository layout

```
├── index.php, board.php, result.php, ...   # Web UI pages
├── rest.php                                # REST API (details, charts, run_start, logs, UI actions)
├── modules/                                # PHP/JS/CSS UI modules
│   ├── config_default.php                  # DB connection and other settings - need to be renamed to config.php
├── static/                                 # Frontend libraries (Bootstrap, Chart.js, jQuery, ...)
├── logs/                                   # Background services and cron logs
├── background/
│   ├── scout.py                            # Collects results from external sources
│   ├── executor.py                         # Executes automation and processes results
│   ├── notifier.py                         # Sends queued notifications (pass rate alerts)
│   ├── general.py                          # Shared helpers (DB, logging, notification HTML)
│   ├── executors/                          # Working directories for the executors
│   ├── parsers/                            # Source parsers (allure_testops, allure_local, ...)
│   ├── notifiers/                          # Notifier implementations (email, ...)
│   ├── config_default.py                   # DB connection and other settings - need to be renamed to config.py
│   ├── credentials.json                    # Credentials for external systems and SMTP
│   └── pyproject.toml                      # Python dependencies (Poetry)
├── boards.sql                              # Schema for the "boards" database
├── boards_demodata.sql                     # Demo data for the "boards" database
├── results.sql                             # Schema for the "results" database
├── results_demodata.sql                    # Demo data for the "results" database
├── results/                                # Stored Allure reports (one folder per result)
└── results_cache/                          # Cache directory for result processing
```

## Deployment

The application is served by an nginx + PHP + PostgreSQL stack from the companion
repository [docker-compose_nginx-php-postgres](https://github.com/IgorSte/docker-compose_nginx-php-postgres).

### 1. Install Docker (Ubuntu)

```bash
apt-get -y update
apt-get -y install ca-certificates curl
install -m 0755 -d /etc/apt/keyrings
curl -fsSL https://download.docker.com/linux/ubuntu/gpg -o /etc/apt/keyrings/docker.asc
chmod a+r /etc/apt/keyrings/docker.asc
echo "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.asc] https://download.docker.com/linux/ubuntu $(. /etc/os-release && echo "jammy") stable" | sudo tee /etc/apt/sources.list.d/docker.list > /dev/null
apt-get -y update
apt-get -y install docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin
systemctl start docker
systemctl enable docker

apt install docker-compose
```

### 2. Clone the repositories

```bash
cd /opt/
git clone git@github.com:IgorSte/docker-compose_nginx-php-postgres.git
git clone git@github.com:IgorSte/ResultsHub.git
```

### 3. Tune and start the stack

In the file `/opt/docker-compose_nginx-php-postgres/docker/conf/nginx/default.conf` edit the `server_name` by adding the related domain, like:
```
server {
    listen 80 default_server;
    listen [::]:80 default_server;
    server_name resultshub.example.com localhost;
```

Start the stack
```bash
cd /opt/docker-compose_nginx-php-postgres/ && APP_PUBLIC_PATH=/opt/ResultsHub docker-compose up -d
```

### 4. Initialize the databases

```bash
apt install postgresql-client
cd /opt/ResultsHub

PGPASSWORD='dbpwd' psql -h localhost -U dbuser -d postgres -c "DROP DATABASE boards;"
PGPASSWORD='dbpwd' psql -h localhost -U dbuser -d postgres -c "CREATE DATABASE boards;"
PGPASSWORD='dbpwd' psql -h localhost -U dbuser -d boards -f boards.sql

PGPASSWORD='dbpwd' psql -h localhost -U dbuser -d postgres -c "DROP DATABASE results;"
PGPASSWORD='dbpwd' psql -h localhost -U dbuser -d postgres -c "CREATE DATABASE results;"
PGPASSWORD='dbpwd' psql -h localhost -U dbuser -d results -f results.sql
```

> **⚠️ Security note:** `dbuser` / `dbpwd` are the default database credentials
> shipped with the docker-compose stack, and they are also referenced in
> `modules/config.php` and `background/config.py`. **Change them before any
> real deployment** — update the password in the docker-compose configuration,
> both config files, and use your new password in the commands above.

## Background services

The background services live in `background/` and use
[Poetry](https://python-poetry.org/) for dependency management.

### Setup

```bash
curl -sSL https://install.python-poetry.org | python3 -
echo 'export PATH="$HOME/.local/bin:$PATH"' >> ~/.bashrc
source ~/.bashrc
sudo add-apt-repository ppa:deadsnakes/ppa
sudo apt update
sudo apt install python3.14 python3.14-venv

sudo apt install -y openjdk-17-jre-headless
wget https://github.com/allure-framework/allure2/releases/download/2.46.2/allure_2.46.2-1_all.deb
sudo apt install -f -y
sudo dpkg -i allure_2.46.2-1_all.deb

cd /opt/ResultsHub/background
poetry install
```

### Credentials

Fill in the general configuration files:

* Move the `modules/config_default.php` to the `modules/config.php` and update its values
* Move the `background/config_default.py` to the `background/config.py` and update its values

Edit `background/credentials.json` and add credentials for each external system
referenced by the `parsers` table and for each notifier referenced by the
`notifiers` table:

```json
{
    "allure_testops": {
        "login": "user",
        "password": "pass"
    },
    "email": {
        "smtp_server": "smtp.example.com",
        "smtp_port": 465,
        "sender": "resultshub@example.com",
        "login": "user",
        "password": "pass"
    }
}
```

### Running

The services perform one iteration per launch, so schedule them with cron
(e.g. every minute).

To run manually:

```bash
cd /opt/ResultsHub/background
poetry run python3 scout.py --credentials credentials.json
poetry run python3 executor.py --credentials credentials.json
poetry run python3 notifier.py --credentials credentials.json
```

### Cron configuration

Add the following entries with `crontab -e` to run the services periodically:

```cron
*/5 * * * * cd /opt/ResultsHub/background && ~/.local/bin/poetry run python3 scout.py --credentials credentials.json >> /opt/ResultsHub/logs/cron.log 2>&1
* * * * * cd /opt/ResultsHub/background && ~/.local/bin/poetry run python3 executor.py --credentials credentials.json >> /opt/ResultsHub/logs/cron.log 2>&1
* * * * * cd /opt/ResultsHub/background && ~/.local/bin/poetry run python3 notifier.py --credentials credentials.json >> /opt/ResultsHub/logs/cron.log 2>&1

# log rotation
0 0 * * * cd /opt/ResultsHub/logs/ && for f in *.log; do [ -f "$f" ] || continue; cp -p "$f" "$(date +\%Y-\%m-\%d)_${f}.bak" && truncate -s 0 "$f"; done
5 0 * * * find /opt/ResultsHub/logs/ -type f -name '*.bak' -mtime +30 -delete
```

> **Note:** cron runs with a minimal environment, so use the full path to the
> poetry binary — find it with `command -v poetry` in a regular shell
> (commonly `/usr/local/bin/poetry` or `~/.local/bin/poetry`).

Logs are written to `logs/scout.log`, `logs/executor.log` and `logs/notifier.log`; cron's own stdout/stderr
goes to `logs/cron.log`.

### Notifications

ResultsHub can send an HTML email alert when a run's pass rate drops to or
below a configurable threshold. The alert email contains the run summary, test
statistics and the list of failed tests with a link to the full report.

To enable it, open the board settings, turn on the notifier and set the
threshold and the destination email address. Every new result collected by
`scout.py` or produced by `executor.py` is then checked, and matching alerts
are queued in the `notifications` table. The `notifier.py` service (already
included in the cron setup above) sends the queued alerts via SMTP, retrying
failed attempts several times before giving up. SMTP is configured under the
`email` key in `background/credentials.json` (see the Credentials section).

## Usage

- **Boards** — group runs into dashboards with sections and comments; track
  pass/fail trends and statistics per run; start the new runs; configure
  pass rate notifications.
- **Machines** — register machines that can execute automation.
- **Sets** — define test sets (command line, environment, artifacts) to be executed.

New runs can be also started from the UI or via the REST API (`/rest/run_start/<id>`),
which makes it easy to trigger executions from CI/CD pipelines.

## License

[Apache License 2.0](LICENSE)
