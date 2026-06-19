<?php
class RBAC
{
	private $module_access;
	function __construct()
	{
		$this->obj =& get_instance();
		$this->obj->module_access = $this->obj->session->userdata('module_access');
		$this->obj->is_supper = $this->obj->session->userdata('is_supper');
	}

	//----------------------------------------------------------------
	function set_access_in_session()
	{
		$data = array();
		if ($this->obj->session->userdata('admin_role_id') == 1) {
			$this->obj->db->from('module');
			$query = $this->obj->db->get();
			foreach ($query->result_array() as $v) {
				$data[$v['controller_name']]['view'] = '';
				$data[$v['controller_name']]['add'] = '';
				$data[$v['controller_name']]['edit'] = '';
				$data[$v['controller_name']]['access'] = '';
				$data[$v['controller_name']]['change_status'] = '';
			}
		} else {
			$this->obj->db->from('module_access');
			$this->obj->db->where('admin_role_id', $this->obj->session->userdata('admin_role_id'));
			$query = $this->obj->db->get();
			foreach ($query->result_array() as $v) {
				$data[$v['module']][$v['operation']] = '';
			}
		}

		$this->obj->session->set_userdata('module_access', $data);

	}


	//--------------------------------------------------------------	
	function check_module_access()
	{
		if ($this->obj->is_supper) {
			return 1;
		} elseif (!$this->check_module_permission($this->obj->uri->segment(1))) //sending controller name
		{
			$back_to = $_SERVER['REQUEST_URI'];
			$back_to = $this->obj->functions->encode($back_to);
			redirect('access_denied/index/' . $back_to);
		}
	}

	//--------------------------------------------------------------	
	function check_module_permission($module) // $module is controller name
	{

		if ($this->obj->uri->segment(1) === 'api') {
			return 1;
		}

		$access = false;

		if ($this->obj->is_supper)
			return true;
		elseif (isset($this->obj->module_access[$module])) {
			foreach ($this->obj->module_access[$module] as $key => $value) {
				if ($key == 'access') {
					$access = true;
				}
			}

			if ($access)
				return 1;
			else
				return 0;
		}
	}

	//--------------------------------------------------------------	
	function check_operation_access()
	{
		if ($this->obj->is_supper) {
			return 1;
		} elseif (!$this->check_operation_permission($this->obj->uri->segment(2))) {

			$back_to = $_SERVER['REQUEST_URI'];
			$back_to = $this->obj->functions->encode($back_to);
			redirect('access_denied/index/' . $back_to);
		}
	}

	//--------------------------------------------------------------	
	function Check_operation_permission($operation)
	{

		if (isset($this->obj->module_access[$this->obj->uri->segment(1)][$operation]))
			return 1;
		else
			return 0;
	}


}
?>