<?php defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->library('mailer');
		$this->load->model('auth_model', 'auth_model');
	}
	public function index()
	{
		if ($this->session->has_userdata('admin_id')) {
			redirect(base_url('dashboard'), 'refresh');
		} else {
			redirect(base_url('login'), 'refresh');
		}
	}
	public function login()
	{
		if ($this->session->has_userdata('admin_id')) {
			redirect(base_url('dashboard'), 'refresh');
		}

		if ($this->input->post('submit')) {

			$this->form_validation->set_rules('email', 'Email', 'trim|required');
			$this->form_validation->set_rules('password', 'Password', 'trim|required');
			$this->form_validation->set_rules('loginAs', 'Login As', 'trim|required');

			if ($this->form_validation->run() == FALSE) {
				$data = array(
					'errors' => validation_errors()
				);
				$this->session->set_flashdata('error', $data['errors']);
				redirect(base_url('login'), 'refresh');
			} else {
				$data = array(
					'email' => $this->input->post('email'),
					'password' => $this->input->post('password'),
					'loginAs' => $this->input->post('loginAs')
				);
				$result = $this->auth_model->login($data);
				if ($result) {
					if ($result['is_active'] == 0) {
						$this->session->set_flashdata('error', 'Account is disabled by Admin!');
						redirect(base_url('auth/login'));
						exit();
					}
					if (count($result)) {
						$admin_data = array(
							'admin_id' => $result['admin_id'],
							'firstname' => $result['firstname'],
							'lastname' => $result['lastname'],
							'admin_role_id' => $result['admin_role_id'],
							'admin_role' => $result['admin_role_title'],
							'vendor_id' => $result['vendor_id']
						);
						if (in_array($result['admin_role_id'], array(2, 4, 5)) && $this->input->post('loginAs') === "buyer") {
							$admin_data['is_buyer'] = 1;
						}

						if (in_array($result['admin_role_id'], array(2, 3, 5)) && $this->input->post('loginAs') === "seller") {
							$admin_data['is_seller'] = 1;
						}
						$this->session->set_userdata($admin_data);
						redirect(base_url('dashboard'), 'refresh');
					}
				} else {
					$this->session->set_flashdata('errors', 'Invalid Username or Password!');
					redirect(base_url('auth/login'));
				}
			}
		} else {
			$this->session->sess_destroy();
			$data['title'] = 'Login';
			$data['navbar'] = false;
			$data['sidebar'] = false;
			$data['footer'] = false;
			$data['bg_cover'] = true;

			$this->load->view('includes/_header', $data);
			$this->load->view('auth/login');
			$this->load->view('includes/_footer', $data);
		}
	}
	public function logout()
	{
		$this->session->sess_destroy();
		redirect(base_url('auth/login'), 'refresh');
	}


}
