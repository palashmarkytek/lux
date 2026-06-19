<?php defined('BASEPATH') or exit('No direct script access allowed');

class Contracts extends MY_Controller
{
	function __construct()
	{

		parent::__construct();
		auth_check(); // check login auth
		$this->rbac->check_module_access();

		$this->load->model('admin_model', 'admin');
		$this->load->model('Activity_model', 'activity_model');
	}

	//-----------------------------------------------------		
	function index($type = '')
	{

		$this->session->set_userdata('filter_type', $type);
		$this->session->set_userdata('filter_keyword', '');
		$this->session->set_userdata('filter_status', '');

		$data['admin_roles'] = $this->admin->get_admin_roles();

		$data['title'] = 'Admin List';

		$this->load->view('includes/_header');
		$this->load->view('admin/index', $data);
		$this->load->view('includes/_footer');
	}

	//---------------------------------------------------------
	function filterdata()
	{

		$this->session->set_userdata('filter_type', $this->input->post('type'));
		$this->session->set_userdata('filter_status', $this->input->post('status'));
		$this->session->set_userdata('filter_keyword', $this->input->post('keyword'));
	}

	//--------------------------------------------------		
	function list_data()
	{
		$data['info'] = $this->admin->get_all();

		$this->load->view('admin/list', $data);
	}

	//-----------------------------------------------------------
	function change_status()
	{
		$this->rbac->check_operation_access(); // check opration permission

		$this->admin->change_status();
	}

	//--------------------------------------------------
	function add()
	{
		$this->rbac->check_operation_access();
		$this->session->set_flashdata('errors', '');

		$data['title'] = 'Add New User';
		$data['admin_roles'] = $this->admin->get_admin_roles();
		$data['insert']['firstname'] = post('firstname');
		$data['insert']['lastname'] = post('lastname');
		$data['insert']['email'] = post('email');
		$data['insert']['mobile_no'] = post('mobile_no');
		$data['insert']['password'] = post('password');
		$data['insert']['admin_role_id'] = post('admin_role_id');
		$data['insert']['doj'] = convertToMysqlDate(post('doj'));
		$data['insert']['additional_mobile_no'] = post('additional_mobile_no');
		$data['insert']['address'] = post('address');

		if ($this->input->post('submit')) {
			$this->form_validation->set_rules('doj', 'Date of Joining', 'trim|required');
			$this->form_validation->set_rules('address', 'Address', 'trim|required');
			$this->form_validation->set_rules('firstname', 'Firstname', 'trim|required');
			$this->form_validation->set_rules('lastname', 'Lastname', 'trim|required');
			$this->form_validation->set_rules('email', 'Email', 'trim|is_unique[ci_admin.email]|valid_email|required', array('is_unique' => 'Email already in our system.Please add unique email.'));
			$this->form_validation->set_rules('mobile_no', 'Number', 'trim|required|regex_match[/^[6-9][0-9]{9}$/]', array('regex_match' => 'Please enter a valid Indian mobile number.'));
			$this->form_validation->set_rules('admin_role_id', 'User Role', 'trim|required');
			$this->form_validation->set_rules('password', 'Password', 'trim|required|min_length[6]');
			$this->form_validation->set_rules('cpassword', 'Confirm Password', 'required|matches[password]');

			if ($this->form_validation->run() == FALSE) {
				$this->session->set_flashdata('errors', validation_errors());
				display('admin/add', $data);
			} else {
				$data['insert']['display_id'] = generateEmployeeId();
				$data['insert']['password'] = password_hash(post('password'), PASSWORD_BCRYPT);
				$data['insert']['is_active'] = 1;
				$data['insert']['leaves_no'] = post('admin_role_id') === 2 ? $this->general_settings['defult_leaves_no'] : 0;
				$data['insert']['created_at'] = today_date();
				$data['insert']['updated_at'] = today_date();

				$user_folder = $data['insert']['firstname'] . ' ' . $data['insert']['lastname'] . '(' . $data['insert']['display_id'] . ')';
				$data_insert = $this->security->xss_clean($data['insert']);
				$result = $this->admin->add_admin($data_insert);
				if ($result) {
					createFolder($user_folder);
					$this->activity_model->add_log(4);

					$this->session->set_flashdata('success', 'User has been added successfully!');
					redirect(base_url('admin'));
				}
			}
		} else {
			display('admin/add', $data);
		}
	}

	//--------------------------------------------------
	function edit($id = "")
	{
		$update = (!$id) ? redirect('admin') : $this->admin->get_admin_by_id($id);
		$this->rbac->check_operation_access();
		$this->session->set_flashdata('errors', '');

		$data['title'] = 'Update User';
		$data['admin_roles'] = $this->admin->get_admin_roles();
		$data['id'] = $id;
		$data['update']['firstname'] = post('firstname', $update);
		$data['update']['lastname'] = post('lastname', $update);
		$data['update']['email'] = post('email', $update);
		$data['update']['mobile_no'] = post('mobile_no', $update);
		$data['update']['is_active'] = post('is_active', $update);
		$data['update']['admin_role_id'] = post('admin_role_id', $update);
		$data['update']['doj'] = convertToMysqlDate(post('doj', $update));
		$data['update']['additional_mobile_no'] = post('additional_mobile_no', $update);
		$data['update']['address'] = post('address', $update);
		$data['update']['display_id'] = post('display_id', $update);
		$data['update']['leaves_no'] = post('leaves_no', $update);
		$data['update']['password'] = post('password');

		if ($this->input->post('submit')) {
			$this->form_validation->set_rules('firstname', 'Firstname', 'trim|required');
			$this->form_validation->set_rules('lastname', 'Lastname', 'trim|required');
			$this->form_validation->set_rules('mobile_no', 'Number', 'trim|required|regex_match[/^[6-9][0-9]{9}$/]', array('regex_match' => 'Please enter a valid Indian mobile number.'));
			$this->form_validation->set_rules('password', 'Password', 'trim|min_length[6]');
			$this->form_validation->set_rules('cpassword', 'Confirm Password', 'trim|matches[password]', [
				'matches' => 'The Confirm Password field does not match the Password field.'
			]);
			$this->form_validation->set_rules('admin_role_id', 'Role', 'trim|required');
			$this->form_validation->set_rules('address', 'Address', 'trim|required');
			$this->form_validation->set_rules('email', 'Email', 'trim|valid_email|required|callback_check_email[' . $update['email'] . ']', array(
				'is_unique' => 'Email already in our system. Please add a unique email.'
			)
			);


			if ($this->form_validation->run() == FALSE) {
				$this->session->set_flashdata('errors', validation_errors());
				display('admin/edit', $data);
			} else {
				if (post('password') != '') {
					$data['update']['password'] = password_hash(post('password', $update), PASSWORD_BCRYPT);
				}
				$data['insert']['updated_at'] = today_date();


				$update_data = $this->security->xss_clean($data['update']);
				$result = $this->admin->edit_admin($update_data, $id);

				if ($result) {
					$this->activity_model->add_log(5);

					$this->session->set_flashdata('success', 'User has been updated successfully!');
					redirect(base_url('admin'));
				}
			}
		} else {
			display('admin/edit', $data);
		}
	}

	public function check_email($new_email, $current_email)
	{
		if ($new_email !== $current_email) {
			if ($this->admin->is_email_unique($new_email)) {
				return TRUE;
			} else {
				$this->form_validation->set_message('check_email', 'Email already in our system. Please add a unique email.');
				return FALSE;
			}
		}
		return TRUE;
	}


	//------------------------------------------------------------
	function delete($id = '')
	{
		$this->rbac->check_operation_access(); // check opration permission

		$this->admin->delete($id);

		// Activity Log 
		$this->activity_model->add_log(6);

		$this->session->set_flashdata('success', 'User has been Deleted Successfully.');
		redirect('admin');
	}

}

