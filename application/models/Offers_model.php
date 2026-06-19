<?php defined('BASEPATH') or exit('No direct script access allowed');

class Offers_model extends CI_Model
{
    public function get_buyers()
    {
        $this->db->from('ci_admin');
        $this->db->where_in('admin_role_id', array(4,5));
        $this->db->where('is_active', 1);
        $this->db->where('vendor_id', $this->session->userdata('vendor_id'));
        $this->db->where('deleted_at', null);
        $query = $this->db->get();
        return $query->result_array();
    }
    
    public function get_tactics()
    {
        $this->db->from('ci_tactic');
        $this->db->where('is_active', 1);
        $this->db->where('vendor_id', $this->session->userdata('vendor_id'));
        $this->db->where('deleted_at', null);
        $query = $this->db->get();
        return $query->result_array();
    }
    
    public function get_by_id($offer_id, $buyer_id)
    {
        $this->db->select('
            o.id AS offer_id,
            oc.display_id AS display_id,
            o.name AS name,
            o.weekly_traffic_estimate AS weekly_traffic_estimate,
            o.is_review AS is_review,
            a.admin_id AS buyer_id,
            CONCAT(a.firstname, " ", a.lastname) AS buyer_name,
            GROUP_CONCAT(t.id ORDER BY t.id) AS tactic_id
        ');
        $this->db->from('ci_offer o');
        $this->db->join('ci_offer_campaign_map oc', 'o.id = oc.offer_id');
        $this->db->join('ci_admin a', 'oc.buyer_id = a.admin_id');
        $this->db->join('ci_offer_tactic_map ot', 'o.id = ot.offer_id');
        $this->db->join('ci_tactic t', 'ot.tactic_id = t.id');
        $this->db->where('o.id', $offer_id);
        $this->db->where('a.admin_id', $buyer_id);
        $this->db->group_by(array('o.id', 'o.name', 'o.weekly_traffic_estimate', 'o.is_review', 'a.admin_id', 'buyer_name'));
        $this->db->order_by('o.id');

        $query = $this->db->get();
        $result = $query->row_array();

        // Convert the comma-separated tactic IDs into an array (if any)
        if ($result && isset($result['tactic_id'])) {
            $result['tactic_id'] = explode(',', $result['tactic_id']);
        }

        return $result;
    }
    
    public function add($data)
    {
        $this->db->insert('ci_offer', $data);
        return $this->db->insert_id();
    }
    
    public function edit($data, $id)
    {
        $this->db->where('id', $id);
        $this->db->update('ci_offer', $data);
        return true;
    }
    
    public function change_status()
    {
        $this->db->set('is_active', $this->input->post('status'));
        $this->db->where('id', $this->input->post('id'));
        $this->db->update('ci_offer');
    }
    
    public function delete($id)
    {
        $this->db->set('deleted_at', today_date());
        $this->db->where('id', $id);
        $this->db->update('ci_offer');
    }
    
    public function upsert_offer_tactic_map($data)
    {
        foreach ($data as $entry) {
            $offer_id = $entry['offer_id'];
            $tactic_id = $entry['tactic_id'];
            $edited_at = $entry['edited_at'];

            // Check if the record exists
            $this->db->from('ci_offer_tactic_map');
            $this->db->where('offer_id', $offer_id);
            $this->db->where('tactic_id', $tactic_id);
            $query = $this->db->get();

            if ($query->num_rows() > 0) {
                // Update the record if it exists
                $this->db->where('offer_id', $offer_id);
                $this->db->where('tactic_id', $tactic_id);
                $this->db->update('ci_offer_tactic_map', array('edited_at' => $edited_at));
            } else {
                // Insert the record if it doesn't exist
                $this->db->insert('ci_offer_tactic_map', array(
                    'offer_id'   => $offer_id,
                    'tactic_id'  => $tactic_id,
                    'created_at' => $edited_at,
                    'edited_at'  => $edited_at,
                ));
            }
        }
    }
    
    /**
     * Get all offers with optional filtering.
     *
     * @param int    $start         Pagination start
     * @param int    $length        Number of records per page (-1 for all)
     * @param string $search_value  Custom search value (searches across multiple columns)
     * @param string $filter_buyer  Buyer filter value
     * @param bool   $isCount       If true, return count instead of records
     * @param string $min_date      Minimum creation date (YYYY-MM-DD)
     * @param string $max_date      Maximum creation date (YYYY-MM-DD)
     *
     * @return mixed
     */
    public function get_all($start = 0, $length = 10, $search_value = '', $filter_buyer = '', $isCount = false, $min_date = '', $max_date = '')
{
    $this->db->select('
        oc.campaign_id AS campaign_id, 
        o.id AS offer_id, 
        o.is_active AS is_active, 
        o.name AS offer_name, 
        a.admin_id AS buyer_id, 
        CONCAT(a.firstname, " ", a.lastname) AS buyer_name, 
        DATE_FORMAT(o.created_at, "%d/%m/%Y") AS added_date, 
        GROUP_CONCAT(t.name ORDER BY t.id SEPARATOR ", ") AS tactics,
        IFNULL(ct.impressions, 0) AS impressions, 
        IFNULL(ct.clicks, 0) AS clicks, 
        IFNULL(c.min_bid, 0) AS min_bid, 
        (
            SELECT COUNT(a.id)
            FROM ci_ad a
            JOIN ci_offer_campaign_map ocm ON a.campaign_id = ocm.campaign_id
            WHERE ocm.offer_id = o.id AND a.is_active = 1 AND a.is_review = 1 AND ocm.buyer_id = oc.buyer_id
        ) AS ad_count
    ');
    $this->db->from('ci_offer o');
    $this->db->join('ci_offer_campaign_map oc', 'o.id = oc.offer_id', 'left');
    $this->db->join('ci_admin a', 'oc.buyer_id = a.admin_id', 'left');
    $this->db->join('ci_offer_tactic_map ot', 'o.id = ot.offer_id', 'left');
    $this->db->join('ci_tactic t', 'ot.tactic_id = t.id', 'left');
    $this->db->join('ci_campaign c', 'c.id = oc.campaign_id', 'left'); // Fetch min_bid
    $this->db->join(
        "(SELECT campaign_id, 
                 SUM(CASE WHEN type='impression' THEN 1 ELSE 0 END) AS impressions, 
                 SUM(CASE WHEN type='click' THEN 1 ELSE 0 END) AS clicks 
          FROM campaign_tracking 
          GROUP BY campaign_id) ct",
        'ct.campaign_id = oc.campaign_id',
        'left'
    );

    // Apply custom search filter across multiple columns
    if (!empty($search_value)) {
        $this->db->group_start();
        $this->db->like('o.name', $search_value);
        $this->db->or_like("CONCAT(a.firstname, ' ', a.lastname)", $search_value);
        $this->db->or_like('o.created_at', $search_value);
        $this->db->or_like('t.name', $search_value);
        $this->db->group_end();
    }

    // Apply date filtering on ci_offer.created_at if provided
    if (!empty($min_date)) {
        $this->db->where('DATE(o.created_at) >=', $min_date);
    }
    if (!empty($max_date)) {
        $this->db->where('DATE(o.created_at) <=', $max_date);
    }

    // Apply buyer filter if provided
    if ($filter_buyer != '') {
        $this->db->where('a.admin_id', $filter_buyer);
    }

    $this->db->where('o.seller_id', $this->session->userdata('admin_id'));
    $this->db->where('o.deleted_at', NULL);
    $this->db->group_by(['o.id', 'o.name', 'buyer_name', 'added_date']);
    $this->db->order_by('o.id');

    // Apply pagination if needed (when not fetching count)
    if ($length != -1 && !$isCount) {
        $this->db->limit($length, $start);
    }

    $query = $this->db->get();

    if ($isCount) {
        return count($query->result_array());
    } else {
        return $query->result_array();
    }
}


    /*public function get_all($start = 0, $length = 10, $search_value = '', $filter_buyer = '', $isCount = false, $min_date = '', $max_date = '')
    {
        $this->db->select('
            oc.campaign_id AS campaign_id, 
            o.id AS offer_id, 
            o.is_active AS is_active, 
            o.name AS offer_name, 
            a.admin_id AS buyer_id, 
            CONCAT(a.firstname, " ", a.lastname) AS buyer_name, 
            DATE_FORMAT(o.created_at, "%d/%m/%Y") AS added_date, 
            GROUP_CONCAT(t.name ORDER BY t.id SEPARATOR ", ") AS tactics,
            IFNULL(ct.impressions, 0) AS impressions, 
            IFNULL(ct.clicks, 0) AS clicks, 
            IFNULL(c.min_bid, 0) AS min_bid
        ');
        $this->db->from('ci_offer o');
        $this->db->join('ci_offer_campaign_map oc', 'o.id = oc.offer_id', 'left');
        $this->db->join('ci_admin a', 'oc.buyer_id = a.admin_id', 'left');
        $this->db->join('ci_offer_tactic_map ot', 'o.id = ot.offer_id', 'left');
        $this->db->join('ci_tactic t', 'ot.tactic_id = t.id', 'left');
        $this->db->join('ci_campaign c', 'c.id = oc.campaign_id', 'left'); // Fetch min_bid
        $this->db->join(
            "(SELECT campaign_id, 
                     SUM(CASE WHEN type='impression' THEN 1 ELSE 0 END) AS impressions, 
                     SUM(CASE WHEN type='click' THEN 1 ELSE 0 END) AS clicks 
              FROM campaign_tracking 
              GROUP BY campaign_id) ct",
            'ct.campaign_id = oc.campaign_id',
            'left'
        );

        // Apply custom search filter across multiple columns
        if (!empty($search_value)) {
            $this->db->group_start();
            $this->db->like('o.name', $search_value);
            $this->db->or_like("CONCAT(a.firstname, ' ', a.lastname)", $search_value);
            $this->db->or_like('o.created_at', $search_value);
            $this->db->or_like('t.name', $search_value);
            $this->db->group_end();
        }

        // Apply date filtering on ci_offer.created_at if provided
        if (!empty($min_date)) {
            $this->db->where('DATE(o.created_at) >=', $min_date);
        }
        if (!empty($max_date)) {
            $this->db->where('DATE(o.created_at) <=', $max_date);
        }

        // Apply buyer filter if provided
        if ($filter_buyer != '') {
            $this->db->where('a.admin_id', $filter_buyer);
        }

        $this->db->where('o.seller_id', $this->session->userdata('admin_id'));
        $this->db->where('o.deleted_at', NULL);
        $this->db->group_by(['o.id', 'o.name', 'buyer_name', 'added_date']);
        $this->db->order_by('o.id');

        // Apply pagination if needed (when not fetching count)
        if ($length != -1 && !$isCount) {
            $this->db->limit($length, $start);
        }

        $query = $this->db->get();
        
        if ($isCount) {
            return count($query->result_array());
        } else {
            return $query->result_array();
        }
    }*/

    public function update_user($id,$data)
	{
		$this->db->where('admin_id', $id);
		$this->db->update('ci_admin', $data);
		return true;
	}
}
