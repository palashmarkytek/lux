<?php
class Vendors_model extends CI_Model
{

	public function get_all()
	{
		$this->db->from('ci_vendor');



		if ($this->session->userdata('filter_status') != ''){
			$this->db->where('is_active', $this->session->userdata('filter_status'));
		}

			


		$filterData = $this->session->userdata('filter_keyword');
		if ($filterData != '') {
			$this->db->group_start();
			$this->db->like('vendor_name', $filterData, 'both', false);
			$this->db->or_like('address', $filterData, 'both', false);
			$this->db->group_end();
		}
		$this->db->order_by('vendor_id', 'desc');

		$query = $this->db->get();

		$module = array();

		if ($query->num_rows() > 0) {
			$module = $query->result_array();
		}

		return $module;
	}
	public function add_vendor($data)
	{
		// Step 1: Insert the new vendor into ci_vendor table
		$this->db->insert('ci_vendor', $data);
	
		// Get the newly inserted vendor_id
		$new_vendor_id = $this->db->insert_id();
	
		// Step 2: Fetch email templates with vendor_id = 0
		$this->db->select('*');
		$this->db->from('ci_email_templates');
		$this->db->where('vendor_id', 0);
		$query = $this->db->get();
	
		// Step 3: Clone email templates for the new vendor
		if ($query->num_rows() > 0) {
			foreach ($query->result() as $template) {
				// Prepare data for insertion
				$template_data = array(
					'name' => $template->name,
					'vendor_id' => $new_vendor_id,  // Set the new vendor_id
					'slug' => $template->slug,  
					'subject' => $template->subject,
					'body' => $template->body,
					'last_update' => date('Y-m-d H:i:s')  // Set current timestamp
				);
	
				// Insert the cloned template into ci_email_templates table
				$this->db->insert('ci_email_templates', $template_data);
			}
			return true;  // Successfully inserted templates for the new vendor
		}
	
		return false;  // No templates found to clone
	}

	public function get_vendor_by_id($id)
	{
		$query = $this->db->get_where('ci_vendor', array('vendor_id' => $id));
		return $result = $query->row_array();
	}

	public function edit_vendor($data, $id)
	{
		$this->db->where('vendor_id', $id);
		$this->db->update('ci_vendor', $data);
		return true;
	}
	function change_status()
	{
		$this->db->set('is_active', $this->input->post('status'));
		$this->db->where('vendor_id', $this->input->post('id'));
		$this->db->update('ci_vendor');
	}

}

?>