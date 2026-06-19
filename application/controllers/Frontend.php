<?php defined('BASEPATH') or exit('No direct script access allowed');

class Frontend extends MY_Controller
{
    public function __construct()
    {
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

        parent::__construct();
        $this->load->model('Frontend_model', 'frontend');
    }

    //-----------------------------------------------------
    public function index($template_id, $ad_id = null)
    {
        if ($ad_id) {
            $data['ad'] = $this->frontend->get_ad_details($ad_id);
            $data['ad']['ad_id'] = $ad_id;
        } else {
            $data['ad']['name'] = '';
            $data['ad']['value_propsition_1'] = '';
            $data['ad']['value_propsition_2'] = '';
            $data['ad']['value_propsition_3'] = '';
            $data['ad']['product_service_desc_1'] = '';
            $data['ad']['product_service_desc_2'] = '';
            $data['ad']['logo'] = '';
            $data['ad']['ad_posted_url'] = '';
            $data['ad']['call_name'] = '';
            $data['ad']['ad_id'] = null;
            $data['ad']['display_id'] = null;
        }

        if ($template_id == 1) {
            $this->load->view('frontend/index', $data);
        } elseif ($template_id == 2) {
            $this->load->view('frontend/index2', $data);
        } elseif ($template_id == 3) {
            $this->load->view('frontend/index3', $data);
        } elseif ($template_id == 4) {
            $this->load->view('frontend/index4', $data);
        }

    }

    public function offer_script($display_id)
    {
        $template_id = 0;
        $data = array();
        if ($display_id) {
            $ad = $this->frontend->get_random_ad_by_campaign($display_id);
            $data['ad'] = $ad;
            $data['ad']['ad_id'] = $ad['id'];
            $template_id = $ad['template_id'];
        } else {
            redirect(base_url());
        }

        if ($template_id == 1) {
            $this->load->view('frontend/index', $data);
        } elseif ($template_id == 2) {
            $this->load->view('frontend/index2', $data);
        } elseif ($template_id == 3) {
            $this->load->view('frontend/index3', $data);
        } elseif ($template_id == 4) {
            $this->load->view('frontend/index4', $data);
        }
    }

}
