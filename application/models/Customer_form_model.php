<?php defined('BASEPATH') or exit('No direct script access allowed');

class Customer_form_model extends CI_Model
{
	public function get_admin_by_token($token)
	{
		$query = $this->db->select('*')
			->from('ci_admin')
			->where('token', $token)
			->where('token_date_time IS NOT NULL', null, false)
			->where('TIMESTAMPDIFF(HOUR, token_date_time, NOW()) <=', 24, false)
			->get();

		if ($query->num_rows() > 0) {
			$admin_data = $query->row_array();
			// Output the final result
			return $admin_data;
		} else {
			return array(); // Return an empty array if token is not valid
		}
	}
	public function is_email_unique($email)
	{
		$this->db->where('email', $email);
		$query = $this->db->get('ci_admin');
		return $query->num_rows() === 0;
	}
	public function update_user_data($token, $data)
	{
		// Fetch the current token and token_date_time for the given admin_id
		$this->db->select('token, token_date_time');
		$this->db->from('ci_admin');
		$this->db->where('token', $token);
		$this->db->where('deleted_at', Null);
		$query = $this->db->get();
		$row = $query->row();

		if ($row) {
			$allow_token_update = true;

			// if (!empty($row->token_date_time)) {
			// 	$datetime1 = new DateTime($row->token_date_time);
			// 	$datetime2 = new DateTime();
			// 	$interval = $datetime1->diff($datetime2);
			// 	$interval->h;
			// 	$hours_passed = $interval->h + ($interval->days * 24);

			// 	// Check if 24 hours have passed
			// 	if ($hours_passed >= 24) {
			// 		$allow_token_update = false;
			// 	}
			// }

			// If allowed, update the token and token_date_time
			if ($allow_token_update) {
				// Update the ci_admin table with the provided data
				$this->db->where('token', $token);
				$this->db->update('ci_admin', $data);
			}
		}

		// Return a message or boolean indicating if the token was updated
		return $allow_token_update;
	}
	public function get_upload_item_by_token($token)
	{
		$data = $this->db
			->select("
            c.id AS category_id,
            c.name AS category_name,
            i.id AS item_id,
            i.name AS item_name,
            IFNULL(p.item_value, '0.00') AS item_value,
            IFNULL(p.is_emailed, '0') AS is_emailed,
            d.id AS doc_id,
            d.name AS document_name,
            d.path AS document_path,
            p.id AS process_data_id
        ")
			->from('ci_process_category c')
			->join('ci_process_items i', 'i.process_category_id = c.id', 'left')
			->join('ci_project_wise_process_data p', "p.item_id = i.id AND MD5(p.project_id) = " . $this->db->escape($token), 'left')
			->join('ci_project_wise_process_document d', 'd.project_wise_process_data_id = p.id', 'left')
			->where('c.status', '1')
			->where('p.is_emailed', '1')
			->where('p.is_document_acepted', '0')
			->order_by('c.name, i.name', 'ASC')
			->get()
			->result_array();

		$result = [];

		foreach ($data as $row) {
			$cat_id = $row['category_id'];
			$item_id = $row['item_id'];

			if (!isset($result[$cat_id])) {
				$result[$cat_id] = [
					'category_id' => $row['category_id'],
					'category_name' => $row['category_name'],
					'items_list' => []
				];
			}

			if (!isset($result[$cat_id]['items_list'][$item_id]) && !empty($item_id)) {
				$result[$cat_id]['items_list'][$item_id] = [
					'id' => $item_id,
					'name' => $row['item_name'],
					'value' => $row['item_value'],
					'is_emailed' => $row['is_emailed'],
					'process_data_id' => $row['process_data_id'],
					'uploads' => []
				];
			}

			if (!empty($row['document_path'])) {
				$result[$cat_id]['items_list'][$item_id]['uploads'][] = [
					'id' => $row['doc_id'],
					'name' => $row['document_name'] ?? basename($row['document_path']),
					'path' => $row['document_path']
				];
			}
		}

		// Normalize arrays
		foreach ($result as &$category) {
			$category['items_list'] = array_values($category['items_list']);
		}

		return array_values($result);
	}
	function getUserProjectDetailsFromToken($token)
	{
		return $this->db
			->select('
				p.project_title,
				p.display_id,
				client.name AS client_name,
				client.mobile_no,
				client.email,
				client.admin_id AS client_id
			')
			->from('ci_projects p')
			->join('ci_admin client', 'p.customer_id = client.admin_id')
			->where('MD5(p.id) =', $token) // no escape(), just pass value
			->where('p.deleted_at IS NULL', null, false)
			->get()
			->row_array();
	}

}