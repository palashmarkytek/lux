<?php defined('BASEPATH') or exit('No direct script access allowed');

class Users_model extends CI_Model
{
	function get_admin_roles()
	{
		$this->db->from('ci_admin_roles');
		$this->db->where('status', 1);
		if ($this->session->userdata('is_supper') == 1) {
			$this->db->where('admin_role_id !=', 1);
		} else {
			$this->db->where_not_in('admin_role_id', [1, 2]); // Exclude 1 and 3
		}
		$query = $this->db->get();
		return $query->result_array();
	}

	function get_vendors()
	{
		$this->db->from('ci_vendor');
		$this->db->where('is_active', 1);
		$query = $this->db->get();
		return $query->result_array();
	}

	public function get_all()
{
    $this->db->select('ci_admin.*, ci_admin_roles.*, ci_vendor.*,ci_admin.is_active as is_active',);
    $this->db->from('ci_admin');
    $this->db->join('ci_admin_roles', 'ci_admin_roles.admin_role_id = ci_admin.admin_role_id');
    $this->db->join('ci_vendor', 'ci_vendor.vendor_id = ci_admin.vendor_id');

    // Filter by role if set
    if ($this->session->userdata('filter_role') != '') {
        $this->db->where('ci_admin.admin_role_id', $this->session->userdata('filter_role'));
    }

    // Filter by vendor if set
    if ($this->session->userdata('filter_vendor') != '') {
        $this->db->where('ci_admin.vendor_id', $this->session->userdata('filter_vendor'));
    }

    // Keyword filter
    $filterData = $this->session->userdata('filter_keyword');
    if (!empty($filterData)) {
        $this->db->group_start();
        $this->db->like('ci_admin_roles.admin_role_title', $filterData);
        $this->db->or_like('ci_admin.firstname', $filterData);
        $this->db->or_like('ci_admin.lastname', $filterData);
        $this->db->or_like('ci_admin.email', $filterData);
        $this->db->or_like('ci_admin.mobile_no', $filterData);
        $this->db->group_end();
    }

    // Restrict to assigned vendor (if applicable)
    if ($this->session->userdata('vendor_id') != 0) {
        $this->db->where('ci_admin.vendor_id', $this->session->userdata('vendor_id'));
    }

    // Exclude super admin role (role_id = 1)
    $this->db->where('ci_admin.admin_role_id !=', 1);

    // Only get non-deleted users
    $this->db->where('ci_admin.deleted_at', NULL);

    // Order by newest first
    $this->db->order_by('ci_admin.admin_id', 'desc');

    // Run the query
    $query = $this->db->get();

    return ($query->num_rows() > 0) ? $query->result_array() : [];
}

function change_status()
{
	$this->db->set('is_active', $this->input->post('status'));
	$this->db->where('admin_id', $this->input->post('id'));
	$this->db->update('ci_admin');
}

public function add_admin($data)
{
	$this->db->insert('ci_admin', $data);
	return true;
}





	public function get_user_detail()
	{
		$id = $this->session->userdata('admin_id');
		$query = $this->db->get_where('ci_admin', array('admin_id' => $id));
		return $result = $query->row_array();
	}
	//--------------------------------------------------------------------
	public function update_user($data)
	{
		$id = $this->session->userdata('admin_id');
		$this->db->where('admin_id', $id);
		$this->db->update('ci_admin', $data);
		return true;
	}
	//--------------------------------------------------------------------
	public function change_pwd($data, $id)
	{
		$this->db->where('admin_id', $id);
		$this->db->update('ci_admin', $data);
		return true;
	}
	//-----------------------------------------------------


	//-----------------------------------------------------
	function get_admin_by_id($id)
	{
		$this->db->from('ci_admin');
		$this->db->join('ci_admin_roles', 'ci_admin_roles.admin_role_id=ci_admin.admin_role_id');
		$this->db->where('admin_id', $id);
		$query = $this->db->get();
		return $query->row_array();
	}

	//-----------------------------------------------------


	//-----------------------------------------------------


	//---------------------------------------------------
	// Edit Admin Record
	public function edit_admin($data, $id)
	{
		$this->db->where('admin_id', $id);
		$this->db->update('ci_admin', $data);
		return true;
	}

	//-----------------------------------------------------


	//-----------------------------------------------------
	function delete($id)
	{
		$this->db->set('deleted_at', today_date());
		$this->db->where('admin_id', $id);
		$this->db->update('ci_admin');
	}

	public function is_email_unique($email)
	{
		$this->db->where('email', $email);
		$query = $this->db->get('ci_admin');
		return $query->num_rows() === 0;
	}
}

?>