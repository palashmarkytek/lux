<?php defined('BASEPATH') or exit('No direct script access allowed');

class Customer_form extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('customer_form_model', 'customer');
    }

    public function index($token)
    {
        $data = array();
        $data['settings'] = get_general_settings();
        $data['token'] = $token;

        // Fetch user details based on the token
        $update = $this->customer->get_admin_by_token($token);

        // If no data found for the given token, load the error view
        if (empty($update)) {
            $this->load->view('customer_form/error', $data);
        } else {
            // Prepare the form with current data, excluding the email field from post handling
            $data['update'] = [
                'firstname' => post('firstname', $update),
                'lastname'  => post('lastname', $update),
                'email'     => post('email', $update), // Do not allow email to be updated
                'phone'     => post('phone', $update),
            ];

            // Check if the form was submitted
            if ($this->input->post('submit')) {

                // Set form validation rules
                $this->form_validation->set_rules('firstname', 'First Name', 'trim|required');
                $this->form_validation->set_rules('lastname', 'Last Name', 'trim|required');
                $this->form_validation->set_rules('phone', 'Phone Number', 'trim|required');

                // Correct Password Validation Rule
                $this->form_validation->set_rules('password', 'Password', 'trim|required|min_length[8]|callback_password_strength');
                $this->form_validation->set_rules('cpassword', 'Confirm Password', 'trim|matches[password]'); // Confirm password should match password

                // If validation fails, show errors and reload the form
                if ($this->form_validation->run() == false) {
                    $this->session->set_flashdata('errors', validation_errors());
                    $this->load->view('customer_form/form', $data);
                } else {
                    // Prepare data for updating, including updated timestamp
                    $data['update']['updated_at'] = today_date();

                    // Update password only if provided and matches the validation
                    if ($this->input->post('password')) {
                        $data['update']['password'] = password_hash(post('password'), PASSWORD_BCRYPT); // Secure password storage
                    }

                    unset($data['update']['email']); // Ensure email is not updated

                    // Clean the input data to prevent XSS attacks
                    $update_data = $this->security->xss_clean($data['update']);
                    $result = $this->customer->update_user_data($token, $update_data);

                    // If update is successful, set success message and redirect, else show failure message
                    if ($result) {
                        $this->session->set_flashdata('success', 'Your information has been updated successfully!');
                        redirect(base_url('lux/' . $token));
                    } else {
                        $this->session->set_flashdata('danger', 'There was an issue updating your information.');
                        redirect(base_url('lux/' . $token));
                    }
                }
            } else {
                // Load the form for the first time with existing data
                $this->load->view('customer_form/form', $data);
            }
        }
    }

    // Custom callback function for password validation
    public function password_strength($password) {
        // Regex: at least 1 uppercase, 1 lowercase, 1 digit, 1 special char, min 8 chars
        $pattern = '/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)' 
                 . '(?=.*[!@#$%^&*()_+\-=\[\]{};\'":\\\\|,.<>\/?])' 
                 . '.{8,}$/';
        if (preg_match($pattern, $password)) {
            return TRUE;  // Valid password
        } else {
            // Set custom error message with {field} placeholder for the field name
            $this->form_validation->set_message(
                'password_strength', 
                'The {field} must be at least 8 characters long and include an uppercase letter, a lowercase letter, a number, and a special character.'
            );
            return FALSE;
        }
    }
}
