<?php defined('BASEPATH') or exit('No direct script access allowed');

class Offers extends MY_Controller
{
    function __construct()
    {
        parent::__construct();
        auth_check();

        $this->load->model('offers_model', 'offers');
    }
    //-----------------------------------------------------
    function index($type = '')
    {
        $this->session->set_userdata('filter_type', $type);
        $this->session->set_userdata('filter_keyword', '');
        $this->session->set_userdata('filter_status', '');

        $data['admin_buyers'] = $this->offers->get_buyers();
        $data['title'] = 'Offer List';

        $this->load->view('includes/_header');
        $this->load->view('offers/index', $data);
        $this->load->view('includes/_footer');
    }
    //---------------------------------------------------------
    function filterdata()
    {
        // Set any additional filters (for example, buyer filter)
        $this->session->set_userdata('filter_buyer', $this->input->post('buyer'));
    }
    //---------------------------------------------------------
    function list_data()
    {
        // Retrieve DataTables parameters
        $draw = $this->input->post('draw');
        $start = $this->input->post('start');
        $length = $this->input->post('length');
        $search = $this->input->post('search');
        $search_value = isset($search['value']) ? $search['value'] : '';

        // Retrieve additional filter parameters (if any)
        $min_date = $this->input->post('min_date');
        $max_date = $this->input->post('max_date');
        $custom_search = $this->input->post('custom_search');

        // Optionally, you can merge/override the DataTables search value with your custom search
        if (!empty($custom_search)) {
            $search_value = $custom_search;
        }

        // Get additional filters (example: buyer filter from session)
        $filter_buyer = $this->session->userdata('filter_buyer');

        // Get total records count without search filtering
        $recordsTotal = $this->offers->get_all($start, $length, '', $filter_buyer, true, $min_date, $max_date);

        // Get total records count with filtering
        $recordsFiltered = $this->offers->get_all($start, $length, $search_value, $filter_buyer, true, $min_date, $max_date);

        // Retrieve paginated data
        $results = $this->offers->get_all($start, $length, $search_value, $filter_buyer, false, $min_date, $max_date);

        $data_arr = array();
        foreach ($results as $row) {
            $nestedData = array();
            $nestedData["offer_name"] = $row['offer_name'];
            $nestedData["buyer_name"] = $row['buyer_name'];

            if ($row['campaign_id']) {
                $nestedData["impressions"] = '<a href="' . base_url('tracking/impression/' . $row['campaign_id']) . '">' . $row['impressions'] . '</a>';
                $nestedData["clicks"] = '<a href="' . base_url('tracking/click/' . $row['campaign_id']) . '">' . $row['clicks'] . '</a>';
            } else {
                $nestedData["impressions"] = '--';
                $nestedData["clicks"] = '--';
            }

            // Calculate CTR
            if (isset($row['clicks'], $row['impressions']) && $row['impressions'] > 0) {
                $ctr = ($row['clicks'] / $row['impressions']) * 100;
                $nestedData["ctr"] = number_format($ctr, 2) . '%';
            } else {
                $nestedData["ctr"] = '0.00%';
            }

            // Calculate RPC
            if (isset($row['min_bid'], $row['clicks']) && $row['clicks'] > 0) {
                $total = $row['min_bid'] * $row['clicks'];
                $cpc = $total / $row['clicks'];
                $nestedData["rpc"] = number_format($cpc, 2);
            } else {
                $nestedData["rpc"] = '0.00';
            }

            // Calculate Revenue
            if (isset($row['min_bid'], $row['clicks']) && $row['clicks'] > 0) {
                $total = $row['min_bid'] * $row['clicks'];
                $nestedData["revenue"] = number_format($total, 2);
            } else {
                $nestedData["revenue"] = '0.00';
            }

            $nestedData["added_date"] = $row['added_date'];

            // Status toggle HTML (ordering disabled in DataTables)
            $checked = ($row['is_active'] == 1) ? "checked" : "";
            $nestedData["is_active"] = '<input class="tgl tgl-ios tgl_checkbox" data-id="' . $row['offer_id'] . '" id="cb_' . $row['offer_id'] . '" type="checkbox" ' . $checked . '/>
                                        <label class="tgl-btn" for="cb_' . $row['offer_id'] . '"></label>';
            if ($row['ad_count'] > 0) {
                $ad_script = '<a href="' . base_url("offers/script/" . $row['offer_id'] . "/" . $row['buyer_id']) . '" class="btn btn-success btn-xs">
                                <i class="fa fa-file-code-o"></i>
                                </a>';
            } else {
                $ad_script = '';
            }

            // Action buttons
            $nestedData["action"] = '<a href="' . base_url("offers/edit/" . $row['offer_id'] . "/" . $row['buyer_id']) . '" class="btn btn-warning btn-xs mr5">
                                         <i class="fa fa-edit"></i>
                                     </a>
                                     <a href="' . base_url("offers/delete/" . $row['offer_id']) . '" onclick="return confirm(\'Are you sure to delete?\')" class="btn btn-danger btn-xs">
                                         <i class="fa fa-remove"></i>
                                     </a>' . $ad_script;

            $data_arr[] = $nestedData;
        }

        $response = array(
            "draw" => intval($draw),
            "recordsTotal" => intval($recordsTotal),
            "recordsFiltered" => intval($recordsFiltered),
            "data" => $data_arr
        );

        header('Content-Type: application/json');
        echo json_encode($response);
    }
    //-----------------------------------------------------------
    function change_status()
    {
        $this->offers->change_status();
    }
    //-----------------------------------------------------------
    function add()
    {
        $this->session->set_flashdata('errors', '');

        $data['title'] = 'Add New Offer';
        $data['admin_buyers'] = $this->offers->get_buyers();
        $data['tactics'] = $this->offers->get_tactics();
        $data['insert']['name'] = post('name');
        $data['insert']['weekly_traffic_estimate'] = post('weekly_traffic_estimate');
        $data['insert']['is_review'] = isset($_POST['is_review']) ? (post('is_review') == 1 ? 1 : 0) : 0;
        $data['insert_temp']['buyer_id'] = post('buyer_id[]');
        $data['insert_temp']['tactic_id'] = [1]; // Example default value

        if ($this->input->post('submit')) {
            $this->form_validation->set_rules('name', 'Name of Offer', 'trim|required');
            $this->form_validation->set_rules('is_review', 'Review', 'trim|required');
            $this->form_validation->set_rules('buyer_id[]', 'Buyer', 'required', array('required' => 'You must select at least one Buyer.'));

            if ($this->form_validation->run() == FALSE) {
                $this->session->set_flashdata('errors', validation_errors());
                display('offers/add', $data);
            } else {
                $data['insert']['is_active'] = 1;
                $data['insert']['seller_id'] = $this->session->userdata('admin_id');
                $data['insert']['created_at'] = today_date();
                $data['insert']['edited_at'] = today_date();

                $data_insert = $this->security->xss_clean($data['insert']);
                $last_inserted_id = $this->offers->add($data_insert);

                if ($last_inserted_id) {
                    $buyer_count = count($data['insert_temp']['buyer_id']);
                    if ($buyer_count) {
                        for ($i = 0; $i < $buyer_count; $i++) {
                            $buyer = array(
                                'offer_id' => $last_inserted_id,
                                'display_id' => base64UrlEncode(date('Y-m-d H:i:s')),
                                'buyer_id' => $data['insert_temp']['buyer_id'][$i],
                                'created_at' => today_date(),
                                'edited_at' => today_date()
                            );
                            $this->db->insert('ci_offer_campaign_map', $buyer);
                        }
                    }
                    $tactic_count = count($data['insert_temp']['tactic_id']);
                    if ($tactic_count) {
                        for ($i = 0; $i < $tactic_count; $i++) {
                            $tactic = array(
                                'offer_id' => $last_inserted_id,
                                'tactic_id' => $data['insert_temp']['tactic_id'][$i],
                                'created_at' => today_date(),
                                'edited_at' => today_date()
                            );
                            $this->db->insert('ci_offer_tactic_map', $tactic);
                        }
                    }

                    $this->session->set_flashdata('success', 'Offer has been added successfully!');
                    redirect(base_url('offers'));
                }
            }
        } else {
            display('offers/add', $data);
        }
    }
    //-----------------------------------------------------------
    function edit($id, $buyer_id)
    {
        $update = (!$id) ? redirect('offers') : $this->offers->get_by_id($id, $buyer_id);
        $this->session->set_flashdata('errors', '');

        $data['title'] = 'Update Order';
        $data['admin_buyers'] = $this->offers->get_buyers();
        $data['tactics'] = $this->offers->get_tactics();
        $data['id'] = $id;
        $data['buyer_id'] = $buyer_id;
        $data['update']['name'] = post('name', $update);
        $data['update']['weekly_traffic_estimate'] = post('weekly_traffic_estimate', $update);
        $data['update']['is_review'] = isset($_POST['is_review']) ? (post('is_review') == 1 ? 1 : 0) : post('is_review', $update);
        $data['insert_temp']['tactic_id'] = [1]; // Example default value
        $data['insert_temp']['buyer_name'] = $update['buyer_name'];

        if ($this->input->post('submit')) {
            $this->form_validation->set_rules('name', 'Name of Offer', 'trim|required');
            $this->form_validation->set_rules('is_review', 'Review', 'trim|required');

            if ($this->form_validation->run() == FALSE) {
                $this->session->set_flashdata('errors', validation_errors());
                display('offers/edit', $data);
            } else {
                $data['update']['edited_at'] = today_date();

                $update_data = $this->security->xss_clean($data['update']);
                $result = $this->offers->edit($update_data, $id);

                if ($result) {
                    $tactic_count = count($data['insert_temp']['tactic_id']);
                    if ($tactic_count) {
                        for ($i = 0; $i < $tactic_count; $i++) {
                            $tactic[] = array(
                                'offer_id' => $id,
                                'tactic_id' => $data['insert_temp']['tactic_id'][$i],
                                'edited_at' => today_date()
                            );
                        }
                        $this->offers->upsert_offer_tactic_map($tactic);
                    }
                    $this->session->set_flashdata('success', 'Offer has been updated successfully!');
                    redirect(base_url('offers'));
                }
            }
        } else {
            display('offers/edit', $data);
        }
    }
    //-----------------------------------------------------------
    function delete($id = '')
    {
        $this->offers->delete($id);
        $this->session->set_flashdata('success', 'Offer has been Deleted Successfully.');
        redirect('offers');
    }
    //-----------------------------------------------------------
    function save_partner()
    {
        if ($this->input->server('REQUEST_METHOD') != 'POST') {
            show_error('No direct access allowed', 403);
        }

        // Load form validation library
        $this->load->library('form_validation');

        // Set custom message for unique email validation
        $this->form_validation->set_message('is_unique', 'This %s is already registered.');

        $this->form_validation->set_rules('firstname', 'First Name', 'trim|required');
        $this->form_validation->set_rules('lastname', 'Last Name', 'trim|required');
        $this->form_validation->set_rules('email', 'Email Address', 'trim|required|valid_email|is_unique[ci_admin.email]');
        $this->form_validation->set_rules('phone', 'Phone', 'trim|required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $response = array(
                'success' => false,
                'message' => validation_errors()
            );
            echo json_encode($response);
            exit;
        }

        // Prepare partner data for insertion
        $data = array(
            'firstname' => $this->input->post('firstname'),
            'lastname' => $this->input->post('lastname'),
            'email' => $this->input->post('email'),
            'phone' => $this->input->post('phone'),
            'vendor_id' => $this->session->userdata('vendor_id'),
            'is_active' => 1,
            'password' => password_hash('password', PASSWORD_BCRYPT),
            'admin_role_id' => 4,
            'created_at' => today_date(),
            'updated_at' => today_date()
        );

        $this->db->insert('ci_admin', $data);
        $insert_id = $this->db->insert_id();

        if ($insert_id) {
            $email_responces = $this->email_link($insert_id);
            $response = array(
                'success' => true,
                'partner_id' => $insert_id,
                'firstname' => $data['firstname'],
                'lastname' => $data['lastname'],
                'message' => $email_responces
            );
        } else {
            $response = array(
                'success' => false,
                'message' => 'Error saving partner'
            );
        }

        header('Content-Type: application/json');
        echo json_encode($response);
    }
    //-----------------------------------------------------------
    function check_duplicate_email()
    {
        // Allow only POST requests
        if ($this->input->server('REQUEST_METHOD') != 'POST') {
            show_error('No direct access allowed', 403);
        }

        // Get the posted email
        $email = $this->input->post('email');

        if ($email) {
            // Check if the email already exists in the ci_admin table
            $this->db->where('email', $email);
            $query = $this->db->get('ci_admin');

            if ($query->num_rows() > 0) {
                // Email is duplicate
                echo "false";
            } else {
                // Email is unique
                echo "true";
            }
        } else {
            // If no email provided, consider it invalid
            echo "false";
        }
    }

    public function email_link($id = '')
    {
        if (!$id) {
            redirect('offers');
        }

        $data['token'] = $this->generateRandomAlphanumeric(8);
        $data['token_date_time'] = today_date();
        $this->offers->update_user($id, $data);

        $user_details = getUserDetails($id);
        $template = getTemplate('welcome');
        $settings = get_general_settings();

        $customerName = $user_details['firstname'] . ' ' . $user_details['lastname'];
        $insertLinkHere = base_url('lux/' . $user_details['token']);
        $search = ['{{full_name}}', '{{link}}'];
        $replace = [$customerName, $insertLinkHere];
        $emailContent = str_replace($search, $replace, $template['body']);

        $return = send_email($id, $to = $user_details['email'], $subject = $template['subject'], $body = $emailContent, $attachment = '', $cc = '');
        if ($return) {
            return 'One time link sent successfully via Email.';
        } else {
            return 'Unable to send mail.';
        }
    }
    public function generateRandomAlphanumeric($length = 6)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';

        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }

        return $randomString;
    }
    function script($id, $buyer_id)
    {
        $script = (!$id) ? redirect('offers') : $this->offers->get_by_id($id, $buyer_id);
        $data['title'] = 'Offer Script';
        $data['script'] = $script;
        display('offers/script', $data);
    }
}
