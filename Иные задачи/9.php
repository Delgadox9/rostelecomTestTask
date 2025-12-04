    <?php

    function show_files($page = 1)
    {
        $session = \Config\Services::session();
        $worker_id = $session->get('logged_in')['worker_id'] ?? null;

        $data['inner_view'] = "filters";

        $model = new ask2sud_model();
        $limit_per_page = 20;
        
        $start_index = $page;

        if ($start_index == 0) {
            $per_page = 0;
            $start_index = $limit_per_page;
        } else {
            $per_page = $start_index;
            $start_index = $start_index + $limit_per_page;
        }

        $total_records = $model->getTotalASA($worker_id);

        if ($total_records > 0) {
            $data['result'] =  $model->ShowAskLimit($worker_id, $per_page, $start_index);
            $config['base_url'] = base_url() . 'index.php/ask/show_files';
            $config['total_rows'] = $total_records;
            $config['per_page'] = $limit_per_page;
            $config['uri_segment'] = 3;
            $data['pager'] = $model->pager;
        }

        echo view('templates/header', $data);
        echo view('ask/show_file', $data);
        echo view('templates/footer_no', $data);
    }