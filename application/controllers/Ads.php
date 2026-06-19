<?php defined('BASEPATH') or exit('No direct script access allowed');

class Ads extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        auth_check();

        $this->load->model('ads_model', 'ads');
        $this->load->model('Activity_model', 'activity_model');
    }

    // Main view
    public function index($campaign_id = '')
    {
        $data = [
            'title' => 'AD List',
            'campaign_id' => $campaign_id
        ];
        $this->load->view('includes/_header');
        $this->load->view('ads/index', $data);
        $this->load->view('includes/_footer');
    }

    // DataTables server-side endpoint with date and keyword filtering
    public function list_data($campaign_id = '')
    {
        // DataTables parameters
        $draw = intval($this->input->get("draw"));
        $start = intval($this->input->get("start"));
        $length = intval($this->input->get("length"));
        $order = $this->input->get("order");
        $search = $this->input->get("search");
        $length = $length ? $length : 10;
        $start = $start ? $start : 0;

        // Additional filtering parameters (from client-side)
        $from_date = $this->input->get("from_date");
        $to_date = $this->input->get("to_date");

        // Get data from model
        $data = $this->ads->get_all_paginated($campaign_id, $from_date, $to_date, $search, $start, $length, $order);
        $totalRecords = $this->ads->get_all_paginated($campaign_id, $from_date, $to_date);
        $totalFiltered = $this->ads->get_all_paginated($campaign_id, $from_date, $to_date, $search);

        $response = array(
            "draw" => $draw,
            "recordsTotal" => count($totalRecords),
            "recordsFiltered" => count($totalFiltered),
            "data" => $data
        );

        echo json_encode($response);
    }

    // Toggle ad active status
    public function change_status()
    {
        $this->ads->change_status();
    }

    // Add a new ad (only accessible to admin_role_id == 2)
    public function add($campaign_id = '')
    {
        if (!$this->session->has_userdata('is_buyer')) {
            redirect('ads', 'refresh');
        }

        $data = [
            'title' => 'Add New Ad',
            'title_review' => 'Add New Ad for Review',
            'campaign_id' => $campaign_id,
            'campaigns' => $this->ads->get_campaign(),
            'actions' => $this->ads->get_call_to_action(),
            'insert' => [
                'campaign_id' => post('campaign_id'),
                'name' => post('name'),
                'template_id' => post('template_id'),
                'ad_posted_url' => post('ad_posted_url'),
                'final_url' => post('final_url')
            ]
        ];

        $template_id = $data['insert']['template_id'];
        if ($template_id != 4) {
            $data['insert'] = array_merge($data['insert'], [
                'value_propsition_1' => post('value_propsition_1'),
                'value_propsition_2' => post('value_propsition_2'),
                'value_propsition_3' => post('value_propsition_3'),
                'product_service_desc_1' => post('product_service_desc_1'),
                'product_service_desc_2' => post('product_service_desc_2'),
                'call_to_action_id' => post('call_to_action_id')
            ]);
        } else {
            $data['insert'] = array_merge($data['insert'], [
                'value_propsition_1' => '',
                'value_propsition_2' => '',
                'value_propsition_3' => '',
                'product_service_desc_1' => '',
                'product_service_desc_2' => '',
                'call_to_action_id' => ''
            ]);
        }

        if ($this->input->post('submit')) {
            if (!$data['campaign_id']) {
                $this->form_validation->set_rules('campaign_id', 'Campaign Name', 'trim|required');
            }
            $this->form_validation->set_rules('name', 'Name', 'trim|required');
            $this->form_validation->set_rules('template_id', 'Template', 'trim|required');
            if ($template_id != 4) {
                $this->form_validation->set_rules('value_propsition_1', 'Value Proposition(1)', 'trim|required');
                $this->form_validation->set_rules('value_propsition_2', 'Value Proposition(2)', 'trim|required');
                $this->form_validation->set_rules('value_propsition_3', 'Value Proposition(3)', 'trim|required');
                $this->form_validation->set_rules('product_service_desc_1', 'Product Service Description(1)', 'trim|required');
                $this->form_validation->set_rules('product_service_desc_2', 'Product Service Description(2)', 'trim|required');
                $this->form_validation->set_rules('call_to_action_id', 'Call To Action', 'trim|required');
            }
            $this->form_validation->set_rules('final_url', 'AD Post Url', 'trim|required|callback_valid_url_custom');
            $this->form_validation->set_rules('ad_posted_url', 'AD Hosted Url', 'trim|required|callback_valid_url_custom');

            if ($this->form_validation->run() == false) {
                $this->session->set_flashdata('errors', validation_errors());
                display('ads/add', $data);
            } else {
                $data['insert']['logo'] = $_FILES ? uploadFile($_FILES, 'logo') : '';
                if (post('submit') === $data['title_review']) {
                    $data['insert']['is_submit_for_review'] = 1;
                }
                $data['insert'] = array_merge($data['insert'], [
                    'display_id' => base64UrlEncode(date('Y-m-d H:i:s')),
                    'is_active' => 1,
                    'created_at' => today_date(),
                    'edited_at' => today_date()
                ]);
                $data_insert = $this->security->xss_clean($data['insert']);
                $last_insert_id = $this->ads->add($data_insert);
                if ($last_insert_id) {
                    $this->session->set_flashdata('success', 'Ad has been added successfully!');
                    redirect(base_url('ads/' . $data['campaign_id']));
                }
            }
        } else {
            display('ads/add', $data);
        }
    }

    // Edit an existing ad (only accessible to admin_role_id == 2)
    public function edit($id = "")
    {
        if (!$this->session->has_userdata('is_buyer')) {
            redirect(base_url('ads'));
        }
        $update = (!$id) ? redirect('ads') : $this->ads->get_by_id($id);

        $data = [
            'title' => 'Update AD',
            'title_review' => 'Update New AD for Review',
            'actions' => $this->ads->get_call_to_action(),
            'id' => $id,
            'update' => [
                'name' => post('name', $update),
                'template_id' => post('template_id', $update),
                'ad_posted_url' => post('ad_posted_url', $update),
                'final_url' => post('final_url', $update)
            ],
            'campaign_name' => $update['campaign_name'],
            'call_name' => $update['call_name'],
            'logo' => $update['logo']
        ];

        $template_id = $data['update']['template_id'];
        if ($template_id != 4) {
            $data['update'] = array_merge($data['update'], [
                'value_propsition_1' => post('value_propsition_1', $update),
                'value_propsition_2' => post('value_propsition_2', $update),
                'value_propsition_3' => post('value_propsition_3', $update),
                'product_service_desc_1' => post('product_service_desc_1', $update),
                'product_service_desc_2' => post('product_service_desc_2', $update),
                'call_to_action_id' => post('call_to_action_id', $update)
            ]);
        } else {
            $data['update'] = array_merge($data['update'], [
                'value_propsition_1' => '',
                'value_propsition_2' => '',
                'value_propsition_3' => '',
                'product_service_desc_1' => '',
                'product_service_desc_2' => '',
                'call_to_action_id' => ''
            ]);
        }

        if ($this->input->post('submit')) {
            $this->form_validation->set_rules('name', 'Name', 'trim|required');
            $this->form_validation->set_rules('template_id', 'Template', 'trim|required');
            if ($template_id != 4) {
                $this->form_validation->set_rules('value_propsition_1', 'Value Proposition(1)', 'trim|required');
                $this->form_validation->set_rules('value_propsition_2', 'Value Proposition(2)', 'trim|required');
                $this->form_validation->set_rules('value_propsition_3', 'Value Proposition(3)', 'trim|required');
                $this->form_validation->set_rules('product_service_desc_1', 'Product Service Description(1)', 'trim|required');
                $this->form_validation->set_rules('product_service_desc_2', 'Product Service Description(2)', 'trim|required');
                $this->form_validation->set_rules('call_to_action_id', 'Call To Action', 'trim|required');
            }
            $this->form_validation->set_rules('final_url', 'AD Post Url', 'trim|required|callback_valid_url_custom');
            $this->form_validation->set_rules('ad_posted_url', 'AD Hosted Url', 'trim|required|callback_valid_url_custom');

            if ($this->form_validation->run() == false) {
                $this->session->set_flashdata('errors', validation_errors());
                display('ads/edit', $data);
            } else {
                if ($_FILES['files']['name'][0]) {
                    $data['update']['logo'] = uploadFile($_FILES, 'logo');
                }
                $data['update']['edited_at'] = today_date();
                if (post('submit') === $data['title_review']) {
                    $data['update']['is_submit_for_review'] = 1;
                }
                $update_data = $this->security->xss_clean($data['update']);
                $result = $this->ads->edit($update_data, $id);
                if ($result) {
                    $this->session->set_flashdata('success', 'Ad has been updated successfully!');
                    redirect(base_url('ads'));
                }
            }
        } else {
            display('ads/edit', $data);
        }
    }

    // Custom URL validation callback
    public function valid_url_custom($str)
    {
        if (filter_var($str, FILTER_VALIDATE_URL) && (strpos($str, 'http://') === 0 || strpos($str, 'https://') === 0)) {
            return TRUE;
        } else {
            $this->form_validation->set_message('valid_url_custom', 'The {field} field must contain a valid URL starting with http or https.');
            return FALSE;
        }
    }

    // Review an ad and add comments
    public function review($id = "")
    {
        $data['comments'] = (!$id) ? redirect('ads') : $this->ads->get_ad_review_details($id);
        $data['title'] = 'Review AD';
        $data['commnet_approved'] = 'Save Comment And Approved';
        $data['id'] = $id;
        $data['insert']['comment'] = post('comment');

        if ($this->input->post('submit')) {
            $this->form_validation->set_rules('comment', 'Comment', 'trim|required');
            if ($this->form_validation->run() == false) {
                $this->session->set_flashdata('errors', validation_errors());
                display('ads/review', $data);
            } else {
                $data['insert'] = array_merge($data['insert'], [
                    'ad_id' => $id,
                    'admin_id' => $this->session->userdata('admin_id'),
                    'created_at' => today_date()
                ]);
                $insert_data = $this->security->xss_clean($data['insert']);
                $result = $this->ads->add_comment($insert_data);
                if (post('submit') === $data['commnet_approved']) {
                    $update_ad = [
                        'is_review' => 1,
                        'edited_at' => today_date()
                    ];
                    $this->ads->edit($update_ad, $id);
                }
                if ($result) {
                    $this->session->set_flashdata('success', 'Comment has been updated successfully!');
                    redirect(base_url('ads'));
                }
            }
        } else {
            display('ads/review', $data);
        }
    }

    // Delete an ad
    public function delete($id = '')
    {
        $this->ads->delete($id);
        $this->activity_model->add_log(6);
        $this->session->set_flashdata('success', 'AD has been deleted successfully.');
        redirect('ads');
    }
}
