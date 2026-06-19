<?php defined('BASEPATH') or exit('No direct script access allowed');

class Users extends MY_Controller
{
	function __construct()
	{
		parent::__construct();
		is_admin();

		$this->load->model('admin/Users_model', 'users');
	}

	//-----------------------------------------------------		
	function index($type = '')
	{

		$this->session->set_userdata('filter_type', $type);
		$this->session->set_userdata('filter_keyword', '');
		$this->session->set_userdata('filter_status', '');

		$data['admin_roles'] = $this->users->get_admin_roles();
		$data['vendors'] = $this->users->get_vendors();

		$data['title'] = 'User List';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/users/index', $data);
		$this->load->view('admin/includes/_footer');
	}

	//---------------------------------------------------------
	function filterdata()
	{
		$this->session->set_userdata('filter_role', $this->input->post('role'));
		$this->session->set_userdata('filter_vendor', $this->input->post('vendor'));
		$this->session->set_userdata('filter_keyword', $this->input->post('keyword'));
	}

	//--------------------------------------------------		
	function list_data()
	{
		$data['info'] = $this->users->get_all();
		$this->load->view('admin/users/list', $data);
	}

	//-----------------------------------------------------------
	function change_status()
	{
		$this->users->change_status();
	}

	//--------------------------------------------------
	function add()
	{
		$this->session->set_flashdata('errors', '');

		$data['title'] = 'Add New User';
		$data['admin_roles'] = $this->users->get_admin_roles();
		$data['vendors'] = $this->users->get_vendors();
		$data['insert']['firstname'] = post('firstname');
		$data['insert']['lastname'] = post('lastname');
		$data['insert']['email'] = post('email');
		$data['insert']['phone'] = post('phone');
		$data['insert']['password'] = post('password');
		$data['insert']['admin_role_id'] = post('admin_role_id');

		if ($this->session->has_userdata('is_supper')) {
			$data['insert']['vendor_id'] = post('vendor_id');
		} else {
			$data['insert']['vendor_id'] = $this->session->userdata('vendor_id');
		}

		if ($this->input->post('submit')) {
			$this->form_validation->set_rules('admin_role_id', 'User Role', 'trim|required');
			if ($this->session->has_userdata('is_supper')) {
				$this->form_validation->set_rules('vendor_id', 'Vendor', 'trim|required');
			}
			$this->form_validation->set_rules('firstname', 'Firstname', 'trim|required');
			$this->form_validation->set_rules('lastname', 'Lastname', 'trim|required');
			$this->form_validation->set_rules('Phone', 'Phone', 'trim');
			$this->form_validation->set_rules('email', 'Email', 'trim|is_unique[ci_admin.email]|valid_email|required', array('is_unique' => 'Email already in our system.Please add unique email.'));
			$this->form_validation->set_rules('password', 'Password', 'trim|required|min_length[6]');
			$this->form_validation->set_rules('cpassword', 'Confirm Password', 'required|matches[password]');

			if ($this->form_validation->run() == FALSE) {
				$this->session->set_flashdata('errors', validation_errors());
				admin_display('admin/users/add', $data);
			} else {

				$data['insert']['password'] = password_hash(post('password'), PASSWORD_BCRYPT);
				$data['insert']['is_active'] = 1;
				$data['insert']['created_at'] = today_date();
				$data['insert']['updated_at'] = today_date();

				$data_insert = $this->security->xss_clean($data['insert']);
				$result = $this->users->add_admin($data_insert);
				if ($result) {
					$this->session->set_flashdata('success', 'User has been added successfully!');
					redirect(base_url('admin/users'));
				}
			}
		} else {
			admin_display('admin/users/add', $data);
		}
	}

	//--------------------------------------------------
	function edit($id = "")
	{
		$update = (!$id) ? redirect('admin') : $this->users->get_admin_by_id($id);
		$this->session->set_flashdata('errors', '');

		$data['title'] = 'Update User';
		$data['admin_roles'] = $this->users->get_admin_roles();
		$data['vendors'] = $this->users->get_vendors();
		$data['id'] = $id;
		$data['update']['firstname'] = post('firstname', $update);
		$data['update']['lastname'] = post('lastname', $update);
		$data['update']['email'] = post('email', $update);
		$data['update']['phone'] = post('phone', $update);
		$data['update']['admin_role_id'] = post('admin_role_id', $update);
		if ($this->session->has_userdata('is_supper')) {
			$data['temp_update']['vendor_id'] = post('vendor_id', $update);
		}
		$data['update']['password'] = post('password');

		if ($this->input->post('submit')) {
			$this->form_validation->set_rules('firstname', 'Firstname', 'trim|required');
			$this->form_validation->set_rules('lastname', 'Lastname', 'trim|required');
			$this->form_validation->set_rules('password', 'Password', 'trim|min_length[6]');
			$this->form_validation->set_rules('cpassword', 'Confirm Password', 'trim|matches[password]', [
				'matches' => 'The Confirm Password field does not match the Password field.'
			]);
			$this->form_validation->set_rules('admin_role_id', 'Role', 'trim|required');
			$this->form_validation->set_rules('phone', 'Phone', 'trim');
			$this->form_validation->set_rules(
				'email',
				'Email',
				'trim|valid_email|required|callback_check_email[' . $update['email'] . ']',
				array(
					'is_unique' => 'Email already in our system. Please add a unique email.'
				)
			);

			if ($this->form_validation->run() == FALSE) {
				$this->session->set_flashdata('errors', validation_errors());
				admin_display('admin/users/edit', $data);
			} else {
				if (post('password') != '') {
					$data['update']['password'] = password_hash(post('password', $update), PASSWORD_BCRYPT);
				}
				$data['insert']['updated_at'] = today_date();

				$update_data = $this->security->xss_clean($data['update']);
				$result = $this->users->edit_admin($update_data, $id);

				if ($result) {
					$this->session->set_flashdata('success', 'User has been updated successfully!');
					redirect(base_url('admin/users'));
				}
			}
		} else {
			admin_display('admin/users/edit', $data);
		}
	}

	public function check_email($new_email, $current_email)
	{
		if ($new_email !== $current_email) {
			if ($this->users->is_email_unique($new_email)) {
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
		$this->users->delete($id);
		$this->session->set_flashdata('success', 'User has been Deleted Successfully.');
		redirect('admin/users');
	}

}

