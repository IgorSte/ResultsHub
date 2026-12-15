CREATE table "results" (
    "id" serial primary key,
    "name" text,
    "parser_id" int,
    "is_stored_locally" boolean default false,

    "build_id" int,
    "scout_base_url" text,
    "full_url" text,
    "set" text default null,
    "machine" varchar(255) default null,

    "start_time" timestamptz,
    "duration_sec" int,
    
    "tests_total" int,
    "tests_passed" int,
    "tests_skipped" int,
    "tests_failed" int,
    "tests_broken" int,

    "execution_log" text,
    "additional_data" text,

    "time" timestamptz default current_timestamp
);


CREATE table "associations" (
    "id" serial primary key,
    "result_id" int,
    "run_id" int,
    foreign key (result_id) references results(id) on delete cascade on update cascade
);
CREATE index run_id_index on associations (run_id);


CREATE table "tests" (
    "id" serial primary key,
    "result_id" int,

    "identifier" varchar(255), -- unique name/id to identify the test across the runs
    "priority" int default 2, -- 0: Smoke, 1: P1, 2: usual
    "tags" text default null,
    "name" text,
    "description" text default null,
    "script_path" text default null, -- test-case script path
    "state" int, -- 0: failed, 1: passed, 2: skipped, 3: broken, -1: unknown
    "full_url" text,
    "failure_reason" text default null,
    "duration_sec" int,
    foreign key (result_id) references results(id) on delete cascade on update cascade
);
CREATE index identifier_index on tests (identifier);
CREATE index result_id_index on tests (result_id);
