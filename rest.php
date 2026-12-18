<?php
    require_once('modules/config.php');
    require_once('modules/general.php');
    require_once('modules/render.php');
    
    $method = $_SERVER['REQUEST_METHOD'];
    $request = isset($_REQUEST['request']) ? explode('/', rtrim($_REQUEST['request'], '/')) : [];

    if ($method == 'GET' && count($request) == 2 && $request[0] == 'details') {
        $response = rest_details_get();
    }
    elseif ($method == 'GET' && count($request) == 2 && $request[0] == 'chart') {
        $response = rest_chart_get();
    }
    elseif ($method == 'GET' && count($request) == 2 && $request[0] == 'executors') {
        $response = rest_executors_get();
    }
    elseif ($method == 'GET' && count($request) == 2 && $request[0] == 'notifications') {
        $response = rest_notifications_get();
    }
    elseif ($method == 'GET' && count($request) == 2 && $request[0] == 'notification') {
        $response = rest_notification_get_html();
        header("Content-Type: text/html; charset=UTF-8");
        echo $response;
        exit;
    }
    elseif ($method == 'GET' && count($request) == 2 && $request[0] == 'result') {
        $response = rest_result_get_html();
        header("Content-Type: text/html; charset=UTF-8");
        echo $response;
        exit;
    }
    elseif ($method == 'POST' && count($request) == 2 && $request[0] == 'board_update') {
        $response = rest_board_update_post();
    }
    elseif ($method == 'GET' && count($request) == 2 && $request[0] == 'run_start') {
        $response = rest_run_start_get();
    }
    elseif ($method == 'POST' && count($request) == 2 && $request[0] == 'run_start') {
        $response = rest_run_start_post();
    }
    elseif ($method == 'POST' && count($request) == 2 && $request[0] == 'run_stop') {
        $response = rest_run_stop_post();
    }
    elseif ($method == 'POST' && count($request) == 2 && $request[0] == 'run_refresh') {
        $response = rest_run_refresh_post();
    }
    elseif ($method == 'GET' && count($request) == 2 && $request[0] == 'board_comment') {
        $response = rest_comment_history_get('board');
    }
    elseif ($method == 'PATCH' && count($request) == 2 && $request[0] == 'board_comment') {
        $response = rest_comment_patch('board');
    }
    elseif ($method == 'GET' && count($request) == 2 && $request[0] == 'section_comment') {
        $response = rest_comment_history_get('section');
    }
    elseif ($method == 'PATCH' && count($request) == 2 && $request[0] == 'section_comment') {
        $response = rest_comment_patch('section');
    }
    elseif ($method == 'GET' && count($request) == 2 && $request[0] == 'run_comment') {
        $response = rest_comment_history_get('run');
    }
    elseif ($method == 'PATCH' && count($request) == 2 && $request[0] == 'run_comment') {
        $response = rest_comment_patch('run');
    }
    elseif ($method == 'GET' && count($request) == 2 && $request[0] == 'set_comment') {
        $response = rest_comment_history_get('set');
    }
    elseif ($method == 'GET' && count($request) == 2 && $request[0] == 'machine_comment') {
        $response = rest_comment_history_get('machine');
    }
    elseif ($method == 'GET' && count($request) == 2 && $request[0] == 'executor_log') {
        $response = executor_log_get();
        header("Content-Type: text/plain; charset=UTF-8");
        echo $response;
        exit;
    }
    elseif ($method == 'GET' && count($request) == 2 && $request[0] == 'result_log') {
        $response = result_log_get();
        header("Content-Type: text/plain; charset=UTF-8");
        echo $response;
        exit;
    }

    // UI change APIs
    elseif ($method == 'PATCH' && count($request) == 2 && $request[0] == 'project') {
        $response = rest_project_patch();
    }
    elseif ($method == 'POST' && count($request) == 2 && $request[0] == 'project') {
        $response = rest_project_post();
    }
    elseif ($method == 'DELETE' && count($request) == 2 && $request[0] == 'project') {
        $response = rest_project_delete();
    }
    elseif ($method == 'PATCH' && count($request) == 2 && $request[0] == 'board') {
        $response = rest_board_patch();
    }
    elseif ($method == 'POST' && count($request) == 2 && $request[0] == 'board') {
        $response = rest_board_post();
    }
    elseif ($method == 'DELETE' && count($request) == 2 && $request[0] == 'board') {
        $response = rest_board_delete();
    }
    elseif ($method == 'POST' && count($request) == 1 && $request[0] == 'board_check_alias') {
        $response = rest_board_alias_check();
    }
    elseif ($method == 'PATCH' && count($request) == 2 && $request[0] == 'section') {
        $response = rest_section_patch();
    }
    elseif ($method == 'POST' && count($request) == 2 && $request[0] == 'section') {
        $response = rest_section_post();
    }
    elseif ($method == 'DELETE' && count($request) == 2 && $request[0] == 'section') {
        $response = rest_section_delete();
    }
    elseif ($method == 'PATCH' && count($request) == 2 && $request[0] == 'set') {
        $response = rest_set_patch();
    }
    elseif ($method == 'POST' && count($request) == 2 && $request[0] == 'set') {
        $response = rest_set_post();
    }
    elseif ($method == 'DELETE' && count($request) == 2 && $request[0] == 'set') {
        $response = rest_set_delete();
    }
    elseif ($method == 'PATCH' && count($request) == 2 && $request[0] == 'machine') {
        $response = rest_machine_patch();
    }
    elseif ($method == 'POST' && count($request) == 2 && $request[0] == 'machine') {
        $response = rest_machine_post();
    }
    elseif ($method == 'DELETE' && count($request) == 2 && $request[0] == 'machine') {
        $response = rest_machine_delete();
    }
    elseif ($method == 'PATCH' && count($request) == 2 && $request[0] == 'run') {
        $response = rest_run_patch();
    }
    elseif ($method == 'POST' && count($request) == 2 && $request[0] == 'run') {
        $response = rest_run_post();
    }
    elseif ($method == 'DELETE' && count($request) == 2 && $request[0] == 'run') {
        $response = rest_run_delete();
    }
    elseif ($method == 'PATCH' && count($request) == 2 && $request[0] == 'order') {
        $response = rest_order_patch();
    }
    else {
        $response = [
            'success' => false,
            'error' => 'unknown request'
        ];
    }


    // sleep(3);
    header("Content-Type: application/json; charset=UTF-8");
    echo json_encode($response);


    function get_payload()
    {
        $json = file_get_contents('php://input');
        return json_decode($json, true);
    }


    function rest_details_get()
    {
        global $request;

        $run_id = $request[1];
        $html_data = render_run_details($run_id);

        $response = [
            'success' => true,
            'data' => $html_data
        ];

        return $response;
    }


    function rest_chart_get()
    {
        global $request;

        $run_id = $request[1];
        $chart_data = get_chart_data($run_id);

        $response = [
            'success' => true,
            'data' => $chart_data
        ];

        return $response;
    }


    function rest_executors_get()
    {
        global $request;

        $machine_id = $request[1];
        $html_data = render_machine_executors($machine_id);

        $response = [
            'success' => true,
            'data' => $html_data
        ];

        return $response;
    }


    function rest_notifications_get()
    {
        global $request;

        $board_id = $request[1];
        $html_data = render_notificaions_list();

        $response = [
            'success' => true,
            'data' => $html_data
        ];

        return $response;
    }


    function rest_notification_get_html()
    {
        global $request;
        global $db;

        $notificaion_id = $request[1];
        $result = $db->get_one('SELECT data from notifications where id = $1', [$notificaion_id]);

        if ($result['data']) return $result['data'];
        else return 'Empty';
    }


    function rest_board_update_post()
    {
        global $db;
        global $request;
        global $conf_board_update_interval;

        $board_id = $request[1];
        $payload = get_payload();
        $previous_time = $payload['previous_time'];

        $sections_list = array();
        $sections = $db->get_all("SELECT * from sections where board_id = $1", [$board_id]);
        foreach ($sections as $section) {
            $sections_list[] = $section['id'];
        }

        // echo "SELECT * from runs where section_id in (".implode(',', $sections_list).") and update_time >= now() - interval '10 seconds'";

        $interval = round($conf_board_update_interval * 1.25, 0);
        $runs = $db->get_all("SELECT * from runs where section_id in (".implode(',', $sections_list).") and update_time >= to_timestamp($1)", [$previous_time]);

        $data_html = '';
        if (count($runs) > 0) {
            $data_html = render_board($board_id);
        }
        
        $response = [
            'success' => true,
            'data' => $data_html
        ];

        return $response;
    }


    function rest_run_start_get()
    {
        global $request;
        global $db;

        $id = $request[1];

        $run_data = $db->get_one("SELECT r.*, s.board_id from runs as r, sections as s where r.id = $1 and r.section_id = s.id", [$id]);
        $set_data = $db->get_one("SELECT s.*, p.name as parser_name from sets as s, parsers as p where s.id = $1 and s.parser_id = p.id", [$run_data['executor_set_id']]);
        
        if ($run_data['executor_machine_id'])
            $machine_data = $db->get_one("SELECT * from machines where id = $1", [$run_data['executor_machine_id']]);
        # selecting automatially if not specified
        else $machine_data = choose_machine_for_executor($run_data['board_id']);

        if ($machine_data) {
            $html = render_run_start_form($run_data, $set_data, $machine_data);

            $response = [
                'success' => true,
                'data' => $html
            ];
        }
        else {
            $response = [
                'success' => false,
                'data' => '',
                'error' => 'Please create a machine for this board first!'
            ];
        }

        return $response;
    }


    function rest_run_start_post()
    {
        global $request;
        global $db;

        $run_id = $request[1];
        $payload = get_payload();
        $set_id = $payload['set_id'];
        $machine_id = $payload['machine_id'];
        $parser_id = $payload['parser_id'];
        $set_git_url = $payload['set_git_url'];
        $set_local_artifacts = $payload['set_local_artifacts'];
        $set_commandline = $payload['set_commandline'];
        $set_json = $payload['set_json'];
        $machine_json = $payload['machine_json'];

        $new_id = $db->insert("INSERT into executors 
            (state, run_id, set_id, machine_id, parser_id, git_url, local_artifacts, commandline, set_json, machine_json) values 
            (1, $run_id, $set_id, $machine_id, $parser_id, '$set_git_url', '$set_local_artifacts', $1, $2, $3)", 
            [$set_commandline, $set_json, $machine_json]);
        
        if ($new_id > 0) {
            $result = $db->query("UPDATE runs set executor_id = $new_id where id = $run_id");
            $run = $db->get_one("SELECT * from runs where id = $1", [$run_id]);
            list($data_html, $stats) = render_run($run);

            $response = [
                'success' => true,
                'data' => $data_html
            ];
        }
        else {
            $response = [
                'success' => false,
                'data' => ''
            ];
        }

        return $response;
    }


    function rest_run_stop_post()
    {
        global $request;
        global $db;

        $run_id = $request[1];
        $payload = get_payload();
        
        $run = $db->get_one("SELECT * from runs where id = $1", [$run_id]);
        if ($run['executor_id']) {
            $result = $db->query("UPDATE executors set state = 90 where id = $1", [$run['executor_id']]);
            list($data_html, $stats) = render_run($run);

            $response = [
                'success' => true,
                'data' => $data_html
            ];
        }
        else {
            $response = [
                'success' => false,
                'data' => ''
            ];
        }

        return $response;
    }


    function rest_run_refresh_post()
    {
        global $request;
        global $db;

        // $num_results_to_refresh = 25;

        $run_id = $request[1];
        // $payload = get_payload();

        // $run = $db->get_one("SELECT * from runs where id = $1", [$run_id]);
        
        // $new_scout_last_build_checked = $run['scout_last_build_checked'] - $num_results_to_refresh;
        // if ($new_scout_last_build_checked < 0) $new_scout_last_build_checked = 0;
        $new_scout_last_build_checked = 0;

        $result = $db->query("UPDATE runs set scout_last_build_checked = $new_scout_last_build_checked where id = $run_id");
        
        if ($result) {
            $response = [
                'success' => true,
                'data' => ''
            ];
        }
        else {
            $response = [
                'success' => false,
                'data' => ''
            ];
        }

        return $response;
    }


    function rest_comment_history_get($type)
    {
        global $request;
        global $db;

        $id = $request[1];
        $comment_data = $db->get_all("SELECT * from comments where {$type}_id = $1 order by id desc", [$id]);
        $data_html = render_comments_history($comment_data);

        $response = [
            'success' => true,
            'data' => $data_html
        ];

        return $response;
    }


    function rest_comment_patch($type)
    {
        global $request;
        global $db;

        $id = $request[1];
        $payload = get_payload();
        $comment = $payload['comment'];

        save_comment($id, $type, $comment);

        $result = $db->query("UPDATE {$type}s set 
            comment = $1
            where id = $id", [$comment]);
        
        if ($result) {
            $data = parse_comment($comment);
            $response = [
                'success' => true,
                'data' => $data
            ];
        }
        else {
            $response = [
                'success' => false,
                'data' => ''
            ];
        }

        return $response;
    }


    function executor_log_get()
    {
        global $request;
        global $db;
        global $db_results;

        $id = $request[1];
        $response = '';

        $executor_data = $db->get_one("SELECT log_file_path, execution_log, result_id from executors where id = $1", [$id]);

        if ($executor_data['result_id']) {
            $result_data = $db_results->get_one("SELECT execution_log from results where id = $1", [$executor_data['result_id']]);
            $response = $result_data['execution_log'];
        }
        elseif ($executor_data['execution_log']) {
            $response = $executor_data['execution_log'];
        }
        else {
            $log_file_path = 'background/'.$executor_data['log_file_path'];
            if ($executor_data['log_file_path'] && file_exists($log_file_path)) {
                $response = file_get_contents($log_file_path);
            }
        }

        return $response;
    }


    function result_log_get()
    {
        global $request;
        global $db_results;

        $id = $request[1];
        $response = '';

        $result_data = $db_results->get_one("SELECT execution_log from results where id = $1", [$id]);
        $response = $result_data['execution_log'];

        return $response;
    }


    function rest_project_patch()
    {
        global $request;
        global $db;

        $payload = get_payload();

        $id = $request[1];
        $name = $payload['name'];

        $result = $db->query("UPDATE projects set name = $1 where id = $id", [$name]);

        if ($result > 0) {
            $response = [
                'success' => true,
                'data' => ''
            ];
        }
        else {
            $response = [
                'success' => false,
                'data' => ''
            ];
        }

        return $response;
    }

    function rest_project_post()
    {
        global $request;
        global $db;

        $payload = get_payload();

        $name = $payload['name'];

        $result = $db->insert("INSERT into projects (name) values ($1)", [$name]);

        if ($result > 0) {
            $response = [
                'success' => true,
                'data' => ''
            ];
        }
        else {
            $response = [
                'success' => false,
                'data' => ''
            ];
        }

        return $response;
    }

    function rest_project_delete()
    {
        global $request;
        global $db;

        $id = $request[1];

        $validation = $db->get_one("SELECT count(*) from boards where project_id = $1", [$id]);
        if ($validation['count'] > 0) {
            $response = [
                'success' => false,
                'data' => '',
                'error' => 'Project is not empty!'
            ];

            return $response;
        }

        $result = $db->query("DELETE from projects where id = $1", [$id]);

        if ($result > 0) {
            $response = [
                'success' => true,
                'data' => ''
            ];
        }
        else {
            $response = [
                'success' => false,
                'data' => ''
            ];
        }

        return $response;
    }


    function rest_board_patch()
    {
        global $request;
        global $db;

        $payload = get_payload();

        $id = $request[1];
        $name = $payload['name'];
        $alias = $payload['alias'];
        $comment = $payload['comment'];
        $project_id = $payload['project_id'];
        $notifier_enabled = $payload['notifier_enabled'];
        $notifier_id = $payload['notifier_id'];
        $notifier_threshold = $payload['notifier_threshold'];
        $notifier_title = $payload['notifier_title'];
        $notifier_destination = $payload['notifier_destination'];

        if ($alias) {
            $validation = $db->get_one("SELECT count(*) from boards where alias = $1 and id != $2", [$alias, $id]);
            if ($validation['count'] > 0) {
                return [
                    'success' => false,
                    'data' => '',
                    'error' => 'Alias is already taken.'
                ];
            }
        }

        save_comment($id, 'board', $comment);

        $result = $db->query("UPDATE boards set
            name = $1,
            alias = $2,
            comment = $3,
            project_id = $4,
            notifier_enabled = $5,
            notifier_id = $6,
            notifier_threshold = $7,
            notifier_title = $8,
            notifier_destination = $9
        where id = $id", [
            $name,
            $alias,
            $comment,
            $project_id,
            $notifier_enabled ? 't' : 'f',
            $notifier_id,
            $notifier_threshold,
            $notifier_title,
            $notifier_destination
        ]);

        if ($result > 0) {
            // $data_html = render_board($id);

            $response = [
                'success' => true,
                'data' => ''
            ];
        }
        else {
            $response = [
                'success' => false,
                'data' => ''
            ];
        }

        return $response;
    }


    function rest_board_post()
    {
        global $request;
        global $db;

        $payload = get_payload();

        $name = $payload['name'];
        $alias = $payload['alias'];
        $comment = $payload['comment'];
        $project_id = $payload['project_id'];
        $notifier_enabled = $payload['notifier_enabled'];
        $notifier_id = $payload['notifier_id'];
        $notifier_threshold = $payload['notifier_threshold'];
        $notifier_title = $payload['notifier_title'];
        $notifier_destination = $payload['notifier_destination'];

        if ($alias) {
            $validation = $db->get_one("SELECT count(*) from boards where alias = $1", [$alias]);
            if ($validation['count'] > 0) {
                return [
                    'success' => false,
                    'data' => '',
                    'error' => 'Alias is already taken.'
                ];
            }
        }

        $new_id = $db->insert("INSERT into boards 
            (name, comment, project_id, notifier_enabled, notifier_id, notifier_threshold, notifier_title, notifier_destination) 
            values ($1, $2, $3, $4, $5, $6, $7, $8)",
            [$name, $comment, $project_id, $notifier_enabled ? 't' : 'f', $notifier_id, $notifier_threshold, $notifier_title, $notifier_destination]);

        if ($new_id > 0) {
            $response = [
                'success' => true,
                'data' => '',
                'new_id' => $new_id
            ];
        }
        else {
            $response = [
                'success' => false,
                'data' => ''
            ];
        }

        return $response;
    }


    function rest_board_delete()
    {
        global $request;
        global $db;

        $payload = get_payload();
        $id = $request[1];

        $validation = $db->get_one("SELECT count(*) from sections where board_id = $1", [$id]);
        if ($validation['count'] > 0) {
            $response = [
                'success' => false,
                'data' => '',
                'error' => 'Board is not empty or have a machine assigned!'
            ];

            return $response;
        }

        $result = $db->query("DELETE from boards where id = $1", [$id]);

        if ($result > 0) {
            $response = [
                'success' => true,
                'data' => ''
            ];
        }
        else {
            $response = [
                'success' => false,
                'data' => ''
            ];
        }

        return $response;
    }


    function rest_board_alias_check()
    {
        global $request;
        global $db;

        $payload = get_payload();
        $id = $payload['id'];
        $alias = $payload['alias'];

        if ($alias) {
            $validation = $db->get_one("SELECT count(*) from boards where alias = $1 and id != $2", [$alias, $id]);
            if ($validation['count'] > 0) {
                return [
                    'success' => false,
                    'data' => '',
                    'error' => 'Alias is already taken.'
                ];
            }
        }
        
        $response = [
            'success' => true,
            'data' => ''
        ];

        return $response;
    }


    function rest_section_patch()
    {
        global $request;
        global $db;

        $payload = get_payload();

        $id = $request[1];
        $name = $payload['name'];
        $comment = $payload['comment'];
        $color = $payload['color'];
        $board_id = $payload['board_id'];

        save_comment($id, 'section', $comment);

        $result = $db->query("UPDATE sections set
            name = $1,
            comment = $2,
            color = '$color',
            board_id = $board_id
        where id = $id", [$name, $comment]);

        if ($result > 0) {
            $section = $db->get_one("SELECT * from sections where id = $1", [$id]);
            $data_html = render_section($section);

            $response = [
                'success' => true,
                'data' => $data_html
            ];
        }
        else {
            $response = [
                'success' => false,
                'data' => ''
            ];
        }

        return $response;
    }

    function rest_section_post()
    {
        global $request;
        global $db;

        $payload = get_payload();

        $name = $payload['name'];
        $comment = $payload['comment'];
        $color = $payload['color'];
        $board_id = $payload['board_id'];

        $result = $db->get_one("SELECT max(sort_order) from sections where board_id = $1;", [$board_id]);
        $max_sort_order = $result['max'] + 1;

        $new_id = $db->insert("INSERT into sections (name, comment, color, board_id, sort_order)
            values ($1, $2, '$color', $board_id, $max_sort_order)", [$name, $comment]);

        if ($new_id > 0) {
            $section = $db->get_one("SELECT * from sections where id = $1", [$new_id]);
            $data_html = render_section($section);

            $response = [
                'success' => true,
                'data' => $data_html
            ];
        }
        else {
            $response = [
                'success' => false,
                'data' => ''
            ];
        }

        return $response;
    }

    function rest_section_delete()
    {
        global $request;
        global $db;

        $payload = get_payload();
        $id = $request[1];

        $validation = $db->get_one("SELECT count(*) from runs where section_id = $1", [$id]);
        if ($validation['count'] > 0) {
            $response = [
                'success' => false,
                'data' => '',
                'error' => 'Section is not empty!'
            ];

            return $response;
        }


        $result = $db->query("DELETE from sections where id = $1", [$id]);

        if ($result > 0) {
            $response = [
                'success' => true,
                'data' => ''
            ];
        }
        else {
            $response = [
                'success' => false,
                'data' => ''
            ];
        }

        return $response;
    }

    function rest_set_patch()
    {
        global $request;
        global $db;

        $payload = get_payload();

        $id = $request[1];
        $name = $payload['name'];
        $parser_id = $payload['parser_id'];
        $comment = $payload['comment'];
        $json = $payload['json'];
        $git_url = $payload['git_url'];
        $local_artifacts = $payload['local_artifacts'];
        $commandline = $payload['commandline'];

        save_comment($id, 'set', $comment);

        $result = $db->query("UPDATE sets set
            name = $1,
            parser_id = $parser_id,
            comment = $2,
            json = $3,
            git_url = '$git_url',
            local_artifacts = '$local_artifacts',
            commandline = $4
        where id = $id", [$name, $comment, $json, $commandline]);


        if ($result > 0) {
            $data_html = render_sets();

            $response = [
                'success' => true,
                'data' => $data_html
            ];
        }
        else {
            $response = [
                'success' => false,
                'data' => ''
            ];
        }

        return $response;
    }

    function rest_set_post()
    {
        global $request;
        global $db;

        $payload = get_payload();

        $name = $payload['name'];
        $parser_id = $payload['parser_id'];
        $comment = $payload['comment'];
        $json = $payload['json'];
        $git_url = $payload['git_url'];
        $local_artifacts = $payload['local_artifacts'];
        $commandline = $payload['commandline'];

        $new_id = $db->insert("INSERT into sets (name, parser_id, comment, json, git_url, local_artifacts, commandline)
            values ($1, $parser_id, $2, $3, '$git_url', '$local_artifacts', $4)", 
            [$name, $comment, $json, $commandline]);

        if ($new_id > 0) {
            $data_html = render_sets();

            $response = [
                'success' => true,
                'data' => $data_html
            ];
        }
        else {
            $response = [
                'success' => false,
                'data' => ''
            ];
        }

        return $response;
    }

    function rest_set_delete()
    {
        global $request;
        global $db;

        $payload = get_payload();
        $id = $request[1];

        $validation = $db->get_all("SELECT name from runs where executor_set_id = $1", [$id]);
        if (count($validation)) {
            $used_by = array();

            foreach ($validation as $v) {
                $used_by[] = $v['name'];
            }

            $response = [
                'success' => false,
                'data' => '',
                'error' => 'Set is used by the runs: '.implode(', ', $used_by)
            ];

            return $response;
        }

        $result = $db->query("DELETE from sets where id = $1", [$id]);

        if ($result > 0) {
            $response = [
                'success' => true,
                'data' => ''
            ];
        }
        else {
            $response = [
                'success' => false,
                'data' => ''
            ];
        }

        return $response;
    }

    function rest_machine_patch()
    {
        global $request;
        global $db;

        $payload = get_payload();

        $id = $request[1];
        $name = $payload['name'];
        $comment = $payload['comment'];
        $json = $payload['json'];
        $hc_ip_port = $payload['hc_ip_port'];
        $board_id = $payload['board_id'];

        save_comment($id, 'machine', $comment);

        $result = $db->query("UPDATE machines set
            name = $1,
            comment = $2,
            json = $3,
            board_id = $board_id,
            hc_ip_port = '$hc_ip_port'
        where id = $id", [$name, $comment, $json]);

        if ($result > 0) {
            $machine = $db->get_one("SELECT * from machines where id = $1", [$id]);
            $data_html = render_machine($machine);

            $response = [
                'success' => true,
                'data' => $data_html
            ];
        }
        else {
            $response = [
                'success' => false,
                'data' => ''
            ];
        }

        return $response;
    }

    function rest_machine_post()
    {
        global $request;
        global $db;

        $payload = get_payload();

        $name = $payload['name'];
        $comment = $payload['comment'];
        $json = $payload['json'];
        $board_id = $payload['board_id'];
        $hc_ip_port = $payload['hc_ip_port'];

        $new_id = $db->insert("INSERT into machines (name, comment, json, board_id, hc_ip_port)
            values ($1, $2, $3, $board_id, '$hc_ip_port')", [$name, $comment, $json]);

        if ($new_id > 0) {
            $data_html = render_machines();

            $response = [
                'success' => true,
                'data' => $data_html
            ];
        }
        else {
            $response = [
                'success' => false,
                'data' => ''
            ];
        }

        return $response;
    }

    function rest_machine_delete()
    {
        global $request;
        global $db;

        $payload = get_payload();
        $id = $request[1];

        $validation = $db->get_all("SELECT name from runs where executor_machine_id = $1", [$id]);
        if (count($validation)) {
            $used_by = array();

            foreach ($validation as $v) {
                $used_by[] = $v['name'];
            }

            $response = [
                'success' => false,
                'data' => '',
                'error' => 'Machine is used by the runs: '.implode(', ', $used_by)
            ];

            return $response;
        }

        $result = $db->query("DELETE from machines where id = $1", [$id]);

        if ($result > 0) {
            $response = [
                'success' => true,
                'data' => ''
            ];
        }
        else {
            $response = [
                'success' => false,
                'data' => ''
            ];
        }

        return $response;
    }

    function rest_run_patch()
    {
        global $request;
        global $db;

        $payload = get_payload();

        $id = $request[1];
        $name = $payload['name'];
        $section_id = $payload['section_id'];
        $tags = $payload['tags'];
        $test_filter = $payload['test_filter'];
        $comment = $payload['comment'];
        $mode = $payload['mode'];
        $scout_parser_id = $payload['scout_parser_id'];
        $scout_base_url = $payload['scout_base_url'];
        $scout_set_filter = $payload['scout_set_filter'];
        $executor_set_id = $payload['executor_set_id'];
        $executor_machine_id = $payload['executor_machine_id'];
        $manual_parser_id = $payload['manual_parser_id'];

        if ($mode != 1) {
            $executor_set_id = 0;
            $executor_machine_id = 0;
        }

        $current_run = $db->get_one("SELECT r.section_id, s.board_id from runs as r, sections as s where r.id = $1 and r.section_id = s.id", [$id]);

        save_comment($id, 'run', $comment);

        $result = $db->query("UPDATE runs set
            name = $1,
            comment = $2,
            section_id = $section_id,
            tags = $3,
            test_filter = $4,
            mode = $mode,
            scout_parser_id = $scout_parser_id,
            scout_base_url = '$scout_base_url',
            scout_set_filter = $5,
            executor_set_id = $executor_set_id,
            executor_machine_id = $executor_machine_id,
            manual_parser_id = $manual_parser_id
        where id = $6", [$name, $comment, $tags, $test_filter, $scout_set_filter, $id]);

        if ($result > 0) {
            $run = $db->get_one("SELECT * from runs where id = $1", [$id]);
            list($data_html, $stats) = render_run($run);

            $data_board_html = '';
            if ($current_run['section_id'] != $section_id) $data_board_html = render_board($current_run['board_id']);

            $response = [
                'success' => true,
                'data' => $data_html,
                'data_board' => $data_board_html
            ];
        }
        else {
            $response = [
                'success' => false,
                'data' => ''
            ];
        }

        return $response;
    }

    function rest_run_post()
    {
        global $request;
        global $db;

        $payload = get_payload();

        $id = $request[1];
        $name = $payload['name'];
        $section_id = $payload['section_id'];
        $tags = $payload['tags'];
        $test_filter = $payload['test_filter'];
        $comment = $payload['comment'];
        $mode = $payload['mode'];
        $scout_parser_id = $payload['scout_parser_id'];
        $scout_base_url = $payload['scout_base_url'];
        $scout_set_filter = $payload['scout_set_filter'];
        $executor_set_id = $payload['executor_set_id'];
        $executor_machine_id = $payload['executor_machine_id'];
        $manual_parser_id = $payload['manual_parser_id'];

        if ($mode != 1) {
            $executor_set_id = 0;
            $executor_machine_id = 0;
        }

        $result = $db->get_one("SELECT max(sort_order) from runs where section_id = $1;", [$section_id]);
        $max_sort_order = $result['max'] + 1;

        $new_id = $db->insert("INSERT into runs 
            (name, comment, section_id, tags, test_filter, mode, scout_parser_id, scout_base_url, scout_set_filter, executor_set_id, executor_machine_id, manual_parser_id, sort_order)
            values 
            ($1, $2, $section_id, $3, $4, $mode, $scout_parser_id, '$scout_base_url', $5, $executor_set_id, $executor_machine_id, $manual_parser_id, $max_sort_order)",
            [$name, $comment, $tags, $test_filter, $scout_set_filter]);

        if ($new_id > 0) {
            $section = $db->get_one("SELECT * from sections where id = $1", [$section_id]);
            $data_html = render_section($section);

            $response = [
                'success' => true,
                'data' => $data_html
            ];
        }
        else {
            $response = [
                'success' => false,
                'data' => ''
            ];
        }

        return $response;
    }

    function rest_run_delete()
    {
        global $request;
        global $db;

        $payload = get_payload();
        $id = $request[1];

        $result = $db->query("DELETE from runs where id = $1", [$id]);

        if ($result > 0) {
            $response = [
                'success' => true,
                'data' => ''
            ];
        }
        else {
            $response = [
                'success' => false,
                'data' => ''
            ];
        }

        return $response;
    }

    function rest_result_get_html()
    {
        global $request;
        global $db_results;

        $result_id = $request[1];
        $result = $db_results->get_one('SELECT * from results where id = $1', [$result_id]);
        if ($result['is_stored_locally'] === 't')
        {
            $html_data = render_result_iframe($result);
            return $html_data;
        }
        else
        {
            header("Location: {$result['full_url']}", true, 302);
            exit;
        }
    }

    function rest_order_patch()
    {
        global $request;
        global $db;

        $payload = get_payload();

        $type = $request[1];
        if ($type != 'runs' && $type != 'sections') exit;
        $ids_list = $payload['ids_list'];
      
        $i = 1;
        $success = true;
        foreach ($ids_list as $id) {
            if ($id) {
                $result = $db->query("UPDATE $type set sort_order = $i where id = $1", [$id]);
                if (!$result) $success = false;
                $i++;
            }
        }

        if ($success) {
            $response = [
                'success' => true,
                'data' => ''
            ];
        }
        else {
            $response = [
                'success' => false,
                'data' => 'Not all orders are updated'
            ];
        }

        return $response;
    }
?>