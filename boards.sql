CREATE table "projects" (
    "id" serial primary key,
    "name" varchar(255)
);


CREATE table "parsers" (
    "id" serial primary key,
    "name" varchar(255),
    "is_local" boolean default false,
    "class_name" varchar(255),
    "credentials_name" varchar(255)
);
INSERT into "parsers" ("name", "is_local", "class_name", "credentials_name") values
    ('Allure TestOps', false, 'AllureTestOps', 'allure_testops'),
    ('Allure local', true, 'AllureLocal', '');


CREATE table "notifiers" (
    "id" serial primary key,
    "name" varchar(255),
    "class_name" varchar(255),
    "credentials_name" varchar(255)
);
INSERT into "notifiers" ("name", "class_name", "credentials_name") values
    ('Email', 'EmailNotifier', 'email');


CREATE table "boards" (
    "id" serial primary key,
    "name" varchar(255),
    "alias" varchar(255) default null,
    "project_id" int default 0,
    "icon" varchar(255) default 'grid-1x2',
    "comment" text default null,
    "is_archived" boolean default false, -- is ignored by scout
    "notifier_enabled" boolean default false,
    "notifier_id" int default 1,
    "notifier_threshold" int default 99,
    "notifier_title" text default null,
    "notifier_destination" text default null
);


CREATE table "sections" (
    "id" serial primary key,
    "board_id" int,
    "name" varchar(255),
    "comment" text default null,
    "color" varchar(255) default '#f8faff',
    "sort_order" int default 0,
    "is_archived" boolean default false, -- is ignored by scout
    foreign key (board_id) references boards(id) on delete restrict on update cascade
);


CREATE table "runs" (
    "id" serial primary key,
    "section_id" int,
    "name" varchar(255),
    "tags" varchar(255),
    "comment" text default null,
    "test_filter" varchar(255) default null, -- to filter by the test
    
    "mode" int default 0, -- 0: scout, 1: executor, 2: manual upload

    -- scout mode
    "scout_parser_id" int default 1, -- parser to be used
    "scout_base_url" text default null,
    "scout_set_filter" varchar(255) default null,
    "scout_last_build_checked" int default 0, -- autopopulated
    "scout_run_in_progress" boolean default false, -- autopopulated
    "scout_run_in_progress_url" text default null, -- autopopulated
    "scout_run_in_progress_results" text default null, -- autopopulated
    "scout_run_in_progress_start_time" timestamptz default null, -- autopopulated

    -- executor mode
    "executor_set_id" int default null,
    "executor_machine_id" int default 0,
    "executor_id" int default null, -- autopopulated

    -- manual mode
    "manual_parser_id" int default 2, -- parser to be used

    "sort_order" int default 0,
    "update_time" timestamptz default current_timestamp,

    foreign key (section_id) references sections(id) on delete restrict on update cascade
);
CREATE index run_index on runs (id);


CREATE table "users" (
    "id" serial primary key,

    "full_name" varchar(255) default null,
    "avatar" bytea default null,
    "email" varchar(255),
    "password" varchar(255) default null,

    "yandex_id" varchar(255) default null,
    "google_id" varchar(255) default null,
    
    "register_time" timestamptz default current_timestamp,
    "login_time" timestamptz default current_timestamp
);
CREATE index email_index on users (email);
CREATE index yandex_id_index on users (yandex_id);
CREATE index google_id_index on users (google_id);


CREATE table "scout" (
    "id" int primary key,
    "start_time" timestamptz default current_timestamp,
    "end_time" timestamptz default current_timestamp
);
INSERT into "scout" values (0, '2026-03-08 14:30:00', '2026-03-08 14:31:00');


CREATE table "machines" (
    "id" serial primary key,
    "name" varchar(255),
    "board_id" int,
    "hc_ip_port" text default null,
    "json" text default null,
    "comment" text default null,

    "status" int default 0, -- 0 - unknown, 1 - up, 2 - down
    "executor_id" int default null,

    foreign key (board_id) references boards(id) on delete restrict on update cascade
);


CREATE table "sets" (
    "id" serial primary key,
    "name" varchar(255),
    "git_url" text default null,
    "local_artifacts" text default null,
    "commandline" text default null,
    "json" text default null,
    "parser_id" int default 2,
    "comment" text default null
);


CREATE table "executors" (
    "id" serial primary key,
    "state" int default 1, -- 1 - queued, 10 - starting, 20 - running, 30 - processing, 90 - stopping, 98 - failed, 99 - stopped, 100 - done
    "run_id" int,
    "set_id" int,
    "machine_id" int,
    "parser_id" int,
    "commandline" text default null,
    "git_url" text default null,
    "local_artifacts" text default null,
    "set_json" text default null,
    "machine_json" text default null,
    "pid" int,
    "working_dir" text default null,
    "log_file_path" text default null,
    "execution_log" text default null,
    "result_id" int default 0,
    "approximate_duration" int default null,
    "start_time" timestamptz default current_timestamp,
    "finish_time" timestamptz
);
CREATE index executor_state_index on executors (state);
CREATE index executor_run_id_index on executors (run_id);
CREATE index executor_machine_id_index on executors (machine_id);


CREATE table "notifications" (
    "id" serial primary key,
    "state" int default 1, -- 1 - queued, 10 - sending, 98 - faled, 99 - cancelled, 100 - sent
    "run_id" int,
    "board_id" int,
    "notifier_id" int,
    "destination" text,
    "title" text,
    "data" text,
    "start_time" timestamptz default current_timestamp,
    "finish_time" timestamptz
);
CREATE index notifications_state_index on notifications (state);


CREATE TABLE "comments" (
    "id" serial primary key,
    "run_id" int REFERENCES "runs"(id) ON DELETE CASCADE,
    "board_id" int REFERENCES "boards"(id) ON DELETE CASCADE,
    "section_id" int REFERENCES "sections"(id) ON DELETE CASCADE,
    "set_id" int REFERENCES "sets"(id) ON DELETE CASCADE,
    "machine_id" int REFERENCES "machines"(id) ON DELETE CASCADE,
    "comment" text NOT NULL,
    "user_id" int REFERENCES "users"(id) ON DELETE SET NULL,
    "create_time" timestamptz NOT NULL DEFAULT now(),

    CONSTRAINT comments_one_parent CHECK (
        num_nonnulls("run_id", "board_id", "section_id", "set_id", "machine_id") = 1
    )
);

CREATE INDEX comments_run_idx ON "comments" ("run_id", "create_time" DESC) WHERE "run_id" IS NOT NULL;
CREATE INDEX comments_board_idx ON "comments" ("board_id", "create_time" DESC) WHERE "board_id" IS NOT NULL;
CREATE INDEX comments_section_idx ON "comments" ("section_id", "create_time" DESC) WHERE "section_id" IS NOT NULL;
CREATE INDEX comments_set_idx ON "comments" ("set_id", "create_time" DESC) WHERE "set_id" IS NOT NULL;
CREATE INDEX comments_machine_idx ON "comments" ("machine_id", "create_time" DESC) WHERE "machine_id" IS NOT NULL;