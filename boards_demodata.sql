INSERT into "projects" ("name") values ('Demo Project');


INSERT into "boards" ("name", "alias", "comment", "project_id") values 
    ('Demo Board', 'demo', '*See your automation health at one page.*

**ResultsHub** is a self-hosted hub for test automation results. It collects automation results from external sources and can also execute automation itself, storing the results in one place with dashboards, trends and drill-down reports.
', 1),
    ('Board two', '', 'Some long text that may describe the<br> <b>dashboards</b>', 1),
    ('Board three', '', 'Some long text that may describe the<br> <b>dashboards</b>', 1);


INSERT into "sections" ("board_id", "name", "comment", "color", "sort_order") values
    (1, 'Demo Section', 'The demo test cases', '#ffffaa', 0),
    (1, 'Demo two', 'some comment', '#cbffcb', 1);


INSERT into "runs" ("section_id", "name", "tags", "comment", "sort_order", "mode", "executor_set_id", "executor_machine_id", "executor_id") values
    (1, 'Demo Run', 'tag one,two', 'MD is **supported** in the comments', 1, 0, null, null, null),
    (1, 'Demo Smoke', 'tag one,two', 'some comment', 2, 0, null, null, null),
    (1, 'Executor One', 'automation', 'running something', 3, 1, 1, 1, 1),
    (2, 'Demo Two', 'tag one,two', 'some comment', 3, 0, null, null, null);


INSERT into "machines" ("name", "board_id", "hc_ip_port", "comment") values 
    ('Machine 1', 1, 'localhost:22', 'A machine placeholder'),
    ('Machine 2', 1, 'localhost:8000', 'A machine placeholder'),
    ('Machine 3', 2, 'localhost:8000', 'A machine placeholder');


INSERT into "sets" ("name", "git_url", "local_artifacts", "comment", "commandline") values
    ('Set 1', '', './local_artifacts/test_one.py', 'Default set', 
        'poetry run python3 -m pytest test_one.py -v --capture=tee-sys --alluredir ./allure-results --clean-alluredir'),
    ('Set 2', 'https://github.com/IgorSte/ResultsHub', '', 'Set 2', '');


INSERT into "executors" ("state", "start_time", "run_id", "set_id", "machine_id", "log_file_path") values 
    (20, now(), 3, 1, 1, 'q');
