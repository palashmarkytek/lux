<?php if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

// -----------------------------------------------------------------------------
//check auth
if (!function_exists('auth_check')) {
    function auth_check()
    {
        // Get a reference to the controller object
        $ci = &get_instance();
        if (!$ci->session->has_userdata('admin_id')) {
            redirect('login', 'refresh');
        }

        // Retrieve the admin role id
        $role_id = $ci->session->userdata('admin_role_id');
        
        // Check if the role id is neither 1 nor 2
        if ($role_id != 3 && $role_id != 4 && $role_id != 5) {
            $ci->session->sess_destroy();
            redirect('login', 'refresh');
        }
    }
}

if (!function_exists('is_supper')) {
    function is_supper()
    {
        // Get a reference to the controller object
        $ci = &get_instance();
        if (!$ci->session->has_userdata('is_supper')) {
            redirect('admin/dashboard', 'refresh');
        }
    }
}

if (!function_exists('is_admin')) {
    function is_admin()
    {
        // Get a reference to the controller object
        $ci = &get_instance();
        
        // Check if admin_id session data exists
        if (!$ci->session->has_userdata('admin_id')) {
            redirect('admin/login', 'refresh');
        }
        
        // Retrieve the admin role id
        $role_id = $ci->session->userdata('admin_role_id');
        
        // Check if the role id is neither 1 nor 2
        if ($role_id != 1 && $role_id != 2) {
            redirect('admin/login', 'refresh');
        }
    }
}


if (!function_exists('admin_common')) {
    function admin_common()
    {
        $ci = &get_instance();
        $ci->session->unset_userdata('errors');

    }
}

// -----------------------------------------------------------------------------
//check front auth

if (!function_exists('front_auth_check')) {
    function front_auth_check()
    {
        // Get a reference to the controller object
        $ci = &get_instance();
        $frontend_session_data = $ci->session->userdata('frontend');
        if (!$frontend_session_data['is_admin_login']) {
            redirect('authhome/login', 'refresh');
        }
    }
}

// -----------------------------------------------------------------------------
// Get General Setting
if (!function_exists('get_general_settings')) {
    function get_general_settings()
    {
        $ci = &get_instance();
        $ci->load->model('admin/setting_model');
        return $ci->setting_model->get_general_settings();
    }
}

// -----------------------------------------------------------------------------
// Generate Admin Sidebar Sub Menu
if (!function_exists('get_sidebar_sub_menu')) {
    function get_sidebar_sub_menu($parent_id)
    {
        $ci = &get_instance();
        $ci->db->select('*');
        $ci->db->where('parent', $parent_id);
        $ci->db->order_by('sort_order', 'asc');
        return $ci->db->get('sub_module')->result_array();
    }
}

// -----------------------------------------------------------------------------
// Make Slug Function
if (!function_exists('make_slug')) {
    function make_slug($string)
    {
        $lower_case_string = strtolower($string);
        $string1 = preg_replace('/[^a-zA-Z0-9 ]/s', '', $lower_case_string);
        return strtolower(preg_replace('/\s+/', '-', $string1));
    }
}
// ----------------------------------------------------------------------------
//print old form data
if (!function_exists('old')) {
    function old($field)
    {
        $ci = &get_instance();
        return html_escape($ci->session->flashdata('form_data')[$field]);
    }
}

// --------------------------------------------------------------------------------
if (!function_exists('date_time')) {
    function date_time($datetime)
    {
        return date('F j, Y', strtotime($datetime));
    }
}

// --------------------------------------------------------------------------------
// limit the no of characters
if (!function_exists('text_limit')) {
    function text_limit($x, $length)
    {
        if (strlen($x) <= $length) {
            echo $x;
        } else {
            $y = substr($x, 0, $length) . '...';
            echo $y;
        }
    }
}

if (!function_exists('post')) {
    function post($filed, $update = array())
    {
        $ci = &get_instance();
        if (count($update) > 0) {

            return ($ci->input->post($filed)) ? $ci->input->post($filed) : $update[$filed];
        } else {
            return ($ci->input->post($filed)) ? $ci->input->post($filed) : '';
        }
    }
}

if (!function_exists('today_date')) {
    function today_date()
    {
        return date('Y-m-d : h:m:s');
    }
}

if (!function_exists('pr')) {
    function pr($input)
    {
        echo '<pre>';
        print_r($input);
        echo '</pre>';
    }
}

if (!function_exists('display')) {
    function display($path, $data)
    {
        $ci = &get_instance();
        $ci->load->view('includes/_header', $data);
        $ci->load->view($path, $data);
        return $ci->load->view('includes/_footer', $data);
    }
}

if (!function_exists('admin_display')) {
    function admin_display($path, $data)
    {
        $ci = &get_instance();
        $ci->load->view('admin/includes/_header', $data);
        $ci->load->view($path, $data);
        return $ci->load->view('admin/includes/_footer', $data);
    }
}

if (!function_exists('generateEmployeeId')) {
    function generateEmployeeId()
    {
        $prefix = "BSRU";
        $ci = &get_instance();
        $ci->db->select('admin_id');
        $ci->db->from('ci_admin');
        $ci->db->order_by('admin_id', 'DESC');
        $ci->db->limit(1);
        $query = $ci->db->get();
        return $prefix . str_pad($query->row()->admin_id, 5, '0', STR_PAD_LEFT);
    }
}

if (!function_exists('generateProjectId')) {
    function generateProjectId()
    {
        $prefix = "BSRP";
        $ci = &get_instance();
        $ci->db->select('id');
        $ci->db->from('ci_projects');
        $ci->db->order_by('id', 'DESC');
        $ci->db->limit(1);
        $query = $ci->db->get();
        return $prefix . str_pad($query->row()->id, 5, '0', STR_PAD_LEFT);
    }
}

if (!function_exists('convertToMysqlDate')) {
    function convertToMysqlDate($inputDate)
    {
        $dateTime = DateTime::createFromFormat('m/d/Y', $inputDate);
        if ($dateTime !== false) {
            return $dateTime->format('Y-m-d');
        } else {
            return '';
        }
    }
}

if (!function_exists('convertFromMysqlDate')) {
    function convertFromMysqlDate($mysqlDate)
    {
        $dateTime = DateTime::createFromFormat('Y-m-d', $mysqlDate);
        if ($dateTime !== false) {
            return $dateTime->format('m/d/Y');
        } else {
            return '';
        }
    }
}

if (!function_exists('createFolder')) {
    function createFolder($folder_name)
    {
        $folderPath = FCPATH . 'documents/' . $folder_name;
        if (!is_dir($folderPath)) {
            mkdir($folderPath, 0755, true);
        }
    }
}

if (!function_exists('uploadFileLog')) {
    function uploadFileLog($file_data, $project_id = NULL, $comment_id = NULL)
    {
        $ci = &get_instance();
        $user_id = $ci->session->userdata('admin_id');
        $username = $ci->session->userdata('firstname') . ' ' . $ci->session->userdata('lastname');
        $log_data = array(
            'admin_id' => $user_id,
            'username' => $username,
            'file' => $file_data['name'],
            'path' => $file_data['path'],
            'project_id' => $project_id,
            'comment_id' => $comment_id,
            'timestamp' => today_date()
        );

        $ci->db->insert('file_upload_log', $log_data);
    }
}

if (!function_exists('uploadFile')) {
    function uploadFile($files, $project_folder)
    {
        $ci = &get_instance();
        $config['upload_path'] = './documents/' . $project_folder . '/';
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['max_size'] = 10240; // 10MB
        $ci->load->library('upload', $config);

        $number_of_files = count($_FILES['files']['name']);

        for ($i = 0; $i < $number_of_files; $i++) {
            $_FILES['files[]']['name'] = $files['files']['name'][$i];
            $_FILES['files[]']['type'] = $files['files']['type'][$i];
            $_FILES['files[]']['tmp_name'] = $files['files']['tmp_name'][$i];
            $_FILES['files[]']['error'] = $files['files']['error'][$i];
            $_FILES['files[]']['size'] = $files['files']['size'][$i];

            if ($ci->upload->do_upload('files[]')) {
                $upload_data = $ci->upload->data();
                return $upload_data['file_name'];
            }
        }
    }
}

if (!function_exists('get_project_folder')) {
    function get_project_folder($project_id)
    {
        $ci = &get_instance();
        $ci->db->select('*');
        $ci->db->from('ci_projects');
        $ci->db->where('id', $project_id);
        $query = $ci->db->get();
        return $query->row()->project_title . '(' . $query->row()->display_id . ')';
    }
}

if (!function_exists('mysql_to_display_date')) {
    function mysql_to_display_date($get_date)
    {
        $timestamp = strtotime($get_date);
        $formatted_date = date('d/m/Y', $timestamp);
        return $formatted_date;
    }
}

if (!function_exists('base64UrlEncode')) {
    function base64UrlEncode($data)
    {
        // Encode data to Base64
        $base64 = base64_encode($data);
        // Remove padding characters
        $base64Url = rtrim($base64, '=');
        // Replace + with -, / with _ for URL-friendly encoding
        $base64Url = strtr($base64Url, '+/', '-_');
        return $base64Url;
    }
}

if (!function_exists('base64UrlDecode')) {
    function base64UrlDecode($data)
    {
        // Replace - with +, _ with / to get Base64 standard format
        $base64 = strtr($data, '-_', '+/');
        // Add padding if necessary
        $padding = strlen($base64) % 4;
        if ($padding > 0) {
            $base64 .= str_repeat('=', 4 - $padding);
        }
        // Decode Base64
        return base64_decode($base64);
    }
}