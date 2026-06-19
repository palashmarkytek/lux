<?php defined('BASEPATH') or exit('No direct script access allowed');

class Campaigns extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        auth_check(); // check login auth

        if (!$this->session->has_userdata('is_buyer')) {
            redirect('dashboard', 'refresh');
        }
        $this->load->model('campaigns_model', 'campaigns');
        $this->load->model('Activity_model', 'activity_model');
    }

    //-----------------------------------------------------
    public function index($type = '')
    {
        $this->session->set_userdata('filter_status', '');
        $data['title'] = 'Campaign List';

        $this->load->view('includes/_header');
        $this->load->view('campaigns/index', $data);
        $this->load->view('includes/_footer');
    }

    //---------------------------------------------------------
    public function filterdata()
    {
        $this->session->set_userdata('filter_status', $this->input->post('status'));
    }

    //--------------------------------------------------
    public function list_data()
    {
        $data['info'] = $this->campaigns->get_all();
        $this->load->view('campaigns/list', $data);
    }

    //-----------------------------------------------------------
    public function change_status()
    {
        $this->campaigns->change_status();
    }

    //--------------------------------------------------
    public function add()
    {
        $this->session->set_flashdata('errors', '');

        $data['title']         = 'Add New Campaign';
        $data['offers']        = $this->campaigns->get_offers_by_buyer();
        $data['buying_model']  = $this->campaigns->get_buying_model();
        $data['insert']['name']              = post('name');
        $data['insert']['daily_budget']      = post('daily_budget');
        $data['insert']['min_bid']           = post('min_bid');
        $data['insert']['buying_model_id']   = post('buying_model_id');
        $data['insert_offer']['offer_id']    = post('offer_id');

        if ($this->input->post('submit')) {
            $this->form_validation->set_rules('name', 'Campaign Name', 'trim|required');
            $this->form_validation->set_rules('daily_budget', 'Daily Budget', 'trim|required');
            $this->form_validation->set_rules('offer_id', 'Partner Campaign', 'trim|required');
            $this->form_validation->set_rules('min_bid', 'Bid', 'trim|required');
            $this->form_validation->set_rules('buying_model_id', 'Buying Model', 'trim|required');

            if ($this->form_validation->run() == FALSE) {
                $this->session->set_flashdata('errors', validation_errors());
                display('campaigns/add', $data);
            } else {
                $data['insert']['is_active']   = 1;
                $data['insert']['created_at']  = today_date();
                $data['insert']['edited_at']   = today_date();

                $data_insert = $this->security->xss_clean($data['insert']);
                $last_insert_id = $this->campaigns->add($data_insert, $data['insert_offer']['offer_id']);

                if ($last_insert_id) {
                    $this->session->set_flashdata('success', 'Campaign has been added successfully!');
                    redirect(base_url('ads/add/' . $last_insert_id));
                }
            }
        } else {
            display('campaigns/add', $data);
        }
    }

    //--------------------------------------------------
    public function edit($id = "")
    {
        $update = (!$id) ? redirect('campaigns') : $this->campaigns->get_by_id($id);
        $this->session->set_flashdata('errors', '');

        $data['title'] = 'Update Campaign';
        $data['offers'] = $this->campaigns->get_offers_by_buyer();
        $data['buying_model'] = $this->campaigns->get_buying_model();
        $data['id'] = $id;
        $data['update']['name'] = post('name', $update);
        $data['update']['daily_budget'] = post('daily_budget', $update);
        $data['update']['min_bid'] = post('min_bid', $update);
        $data['update']['buying_model_id'] = post('buying_model_id', $update);
        $data['update_offer']['offer'] = $update['seller_name'] . ' (' . $update['offer_name'] . ')';

        if ($this->input->post('submit')) {
            $this->form_validation->set_rules('name', 'Campaign Name', 'trim|required');
            $this->form_validation->set_rules('daily_budget', 'Daily Budget', 'trim|required');
            $this->form_validation->set_rules('min_bid', 'Bid', 'trim|required');
            $this->form_validation->set_rules('buying_model_id', 'Buying Model', 'trim|required');

            if ($this->form_validation->run() == FALSE) {
                $this->session->set_flashdata('errors', validation_errors());
                display('campaigns/edit', $data);
            } else {
                $data['insert']['edited_at'] = today_date();
                $update_data = $this->security->xss_clean($data['update']);
                $result = $this->campaigns->edit($update_data, $id);

                if ($result) {
                    $this->session->set_flashdata('success', 'Campaign has been updated successfully!');
                    redirect(base_url('campaigns'));
                }
            }
        } else {
            display('campaigns/edit', $data);
        }
    }

    //------------------------------------------------------------
    public function delete($id = '')
    {
        $this->campaigns->delete($id);

        // Activity Log 
        $this->activity_model->add_log(6);

        $this->session->set_flashdata('success', 'Campaign has been Deleted Successfully.');
        redirect('campaigns');
    }

    //=======================================================
    // Modified and optimized list_data_json method
    //=======================================================
    public function list_data_json()
    {
        // Define the columns (adjust indices as needed)
        $columns = array(
            0 => 'a_seller.firstname', // Seller (Partner) name
            1 => 'o.name',             // Offer name
            2 => 'c.daily_budget',
            3 => 'c.min_bid',
            4 => 'ct.clicks',
            5 => 'ct.impressions'
        );

        // Read DataTables parameters
        $draw        = intval($this->input->post('draw'));
        $start       = intval($this->input->post('start'));
        $length      = intval($this->input->post('length'));
        $searchValue = trim($this->input->post('keyword'));
        $from_date   = trim($this->input->post('from_date'));
        $to_date     = trim($this->input->post('to_date'));

        // Ordering parameters
        $orderInfo       = $this->input->post('order');
        $orderColumnIndex = isset($orderInfo[0]['column']) ? $orderInfo[0]['column'] : 0;
        $orderDir        = isset($orderInfo[0]['dir']) ? $orderInfo[0]['dir'] : 'asc';
        $orderColumn     = isset($columns[$orderColumnIndex]) ? $columns[$orderColumnIndex] : 'c.id';

        // Get total records count
        $totalRecords = $this->campaigns->count_all_campaigns();

        // Apply filters if a search keyword or date range is provided
        if (!empty($searchValue) || !empty($from_date) || !empty($to_date)) {
            $totalFiltered = $this->campaigns->count_filtered_campaigns($searchValue, $from_date, $to_date);
            $campaigns     = $this->campaigns->get_campaigns($start, $length, $searchValue, $from_date, $to_date, $orderColumn, $orderDir);
        } else {
            $totalFiltered = $totalRecords;
            $campaigns     = $this->campaigns->get_campaigns($start, $length, '', '', '', $orderColumn, $orderDir);
        }

        // Prepare the data array
        $data = array();
        foreach ($campaigns as $row) {
            // Calculate CTR and CPC
            $ctr       = ($row['impressions'] > 0) ? ($row['clicks'] / $row['impressions']) * 100 : 0;
            $totalCost = $row['min_bid'] * $row['clicks'];
            $cpc       = ($row['clicks'] > 0) ? $totalCost / $row['clicks'] : 0;

            // Build the row data
            $nestedData   = array();
            $nestedData[] = $row['seller_name'];
            $nestedData[] = $row['offer_name'];
            $nestedData[] = $row['daily_budget'];
            $nestedData[] = ''; // Type placeholder (if needed)
            $nestedData[] = $row['min_bid'];
            $nestedData[] = '<a href="' . base_url('tracking/click/' . $row['campaign_id']) . '">' . $row['clicks'] . '</a>';
            $nestedData[] = '<a href="' . base_url('tracking/impression/' . $row['campaign_id']) . '">' . $row['impressions'] . '</a>';
            $nestedData[] = number_format($ctr, 2) . '%';
            $nestedData[] = number_format($cpc, 2);
            $nestedData[] = '0'; // CPL
            $nestedData[] = number_format($totalCost, 2);
            $nestedData[] = ''; // Conversions placeholder
            $nestedData[] = ''; // CVR placeholder
            $nestedData[] = ''; // ROAS placeholder
            $nestedData[] = ''; // Revenue placeholder
            $nestedData[] = "<input class='tgl tgl-ios tgl_checkbox' data-id='" . $row['campaign_id'] . "' id='cb_" . $row['campaign_id'] . "' type='checkbox' " . ($row['is_active'] == 1 ? "checked" : "") . " />
                              <label class='tgl-btn' for='cb_" . $row['campaign_id'] . "'></label>";

            $actions  = '<a href="' . base_url("campaigns/edit/" . $row['campaign_id']) . '" class="btn btn-success btn-xs mr5"><i class="fa fa-edit"></i></a>
                         <a href="' . base_url("ads/" . $row['campaign_id']) . '" class="btn btn-warning btn-xs mr5"><i class="fa fa-eye"></i></a>
                         <a href="' . base_url("campaigns/delete/" . $row['campaign_id']) . '" onclick="return confirm(\'Are you sure to delete?\')" class="btn btn-danger btn-xs"><i class="fa fa-remove"></i></a>';
            $nestedData[] = $actions;

            $data[] = $nestedData;
        }

        // Prepare JSON response
        $json_data = array(
            "draw"            => $draw,
            "recordsTotal"    => $totalRecords,
            "recordsFiltered" => $totalFiltered,
            "data"            => $data
        );

        header('Content-Type: application/json');
        echo json_encode($json_data);
    }
}
