<?php defined('BASEPATH') or exit('No direct script access allowed');

class Tracking extends MY_Controller
{
    function __construct()
    {
        parent::__construct();
        auth_check(); 
        $this->load->model('Tracking_model', 'tracking');
        $this->load->library('user_agent');
    }

    //-----------------------------------------------------
    function index($type = null, $campaign_id = null)
    {
        // Redirect to the previous page if $type or $campaign_id is missing
        if (empty($type) || empty($campaign_id)) {
            $referer = $this->agent->referrer() ? $this->agent->referrer() : base_url('tracking');
            redirect($referer);
        }

        $this->session->unset_userdata(['filter_type', 'filter_campaign_id']);
        $this->session->set_userdata('filter_type', $type);
        $this->session->set_userdata('filter_campaign_id', $campaign_id);
        
        $data['title'] = 'Tracking Data';
        $this->load->view('includes/_header');
        $this->load->view('tracking/index', $data);
        $this->load->view('includes/_footer');
    }

    public function list_data()
    {
        $campaign_id = $this->session->userdata('filter_campaign_id');
    
        // Read DataTables parameters
        $draw    = intval($this->input->post('draw'));
        $start   = intval($this->input->post('start'));
        $length  = intval($this->input->post('length'));
        $search  = $this->input->post('search')['value'];
        $order   = $this->input->post('order');
        $columns = $this->input->post('columns');
    
        // Read extra filter parameters from the AJAX request
        $min_date      = $this->input->post('min_date');
        $max_date      = $this->input->post('max_date');
        $custom_search = $this->input->post('custom_search');
    
        // Get the filtered data and counts from the model
        $data            = $this->tracking->get_all_data($campaign_id, $start, $length, $search, $order, $columns, $min_date, $max_date, $custom_search);
        $recordsTotal    = $this->tracking->get_count_all($campaign_id);
        $recordsFiltered = $this->tracking->get_count_filtered($campaign_id, $search, $min_date, $max_date, $custom_search);
    
        // Prepare the JSON response
        $response = array(
            "draw"            => $draw,
            "recordsTotal"    => $recordsTotal,
            "recordsFiltered" => $recordsFiltered,
            "data"            => $data
        );
    
        echo json_encode($response);
    }
}
