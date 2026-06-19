<?php defined('BASEPATH') or exit('No direct script access allowed');

class Vendors extends MY_Controller
{
	function __construct()
	{

		parent::__construct();
		is_admin();
		is_supper();

		$this->load->model('admin/vendors_model', 'vendors_model');
	}

	//-----------------------------------------------------		
	function index($type = '')
	{

		$data['title'] = 'Vendors List';

		$this->load->view('admin/includes/_header');
		$this->load->view('admin/vendors/index', $data);
		$this->load->view('admin/includes/_footer');
	}

	//---------------------------------------------------------
	function filterdata()
	{
		$this->session->set_userdata('filter_status', $this->input->post('status'));
		$this->session->set_userdata('filter_keyword', $this->input->post('keyword'));
	}

	//--------------------------------------------------		
	function list_data()
	{
		$data['info'] = $this->vendors_model->get_all();

		$this->load->view('admin/vendors/list', $data);
	}

	//-----------------------------------------------------------
	function change_status()
	{
		$this->vendors_model->change_status();
	}

	//--------------------------------------------------
	function add()
	{
		$this->session->set_flashdata('errors', '');

		$data['title'] = 'Add New Vendors';
		$data['insert']['vendor_name'] = post('vendor_name');
		$data['insert']['address'] = post('address');

		if ($this->input->post('submit')) {
			$this->form_validation->set_rules('address', 'Address', 'trim');
			$this->form_validation->set_rules('vendor_name', 'Vendor name', 'trim|required');

			if ($this->form_validation->run() == FALSE) {
				$this->session->set_flashdata('errors', validation_errors());
				admin_display('admin/vendors/add', $data);
			} else {
				$data['insert']['created_on'] = today_date();

				$data_insert = $this->security->xss_clean($data['insert']);
				$result = $this->vendors_model->add_vendor($data_insert);
				if ($result) {
					$this->session->set_flashdata('success', 'Vendor has been added successfully!');
					redirect(base_url('admin/vendors'));
				}
			}
		} else {
			admin_display('admin/vendors/add', $data);
		}
	}

	//--------------------------------------------------
	function edit($id = "")
	{
		$update = (!$id) ? redirect('admin/vendors') : $this->vendors_model->get_vendor_by_id($id);
		$this->rbac->check_operation_access();
		$this->session->set_flashdata('errors', '');

		$data['title'] = 'Update Vendor';
		$data['vendor_id'] = $id;
		$data['update']['vendor_name'] = post('vendor_name', $update);
		$data['update']['address'] = post('address', $update);
		

		if ($this->input->post('submit')) {
			$this->form_validation->set_rules('address', 'Address', 'trim');
			$this->form_validation->set_rules('vendor_name', 'Vendor name', 'trim|required');


			if ($this->form_validation->run() == FALSE) {
				$this->session->set_flashdata('errors', validation_errors());
				admin_display('admin/vendors/edit', $data);
			} else {

				$update_data = $this->security->xss_clean($data['update']);
				$result = $this->vendors_model->edit_vendor($update_data, $id);

				if ($result) {
					$this->session->set_flashdata('success', 'Vendor has been updated successfully!');
					redirect(base_url('admin/vendors'));
				}
			}
		} else {
			admin_display('admin/vendors/edit', $data);
		}
	}


}

