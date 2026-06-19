<?php defined('BASEPATH') or exit('No direct script access allowed');

class Campaigns_model extends CI_Model
{
    // Get offers for the current buyer that haven't been mapped to a campaign
    public function get_offers_by_buyer()
    {
        $this->db->select('
            a_seller.admin_id AS seller_id,
            CONCAT(a_seller.firstname, " ", a_seller.lastname) AS seller_name,
            o.name AS offer_name,
            o.id AS offer_id
        ');
        $this->db->from('ci_offer o');
        $this->db->join('ci_offer_campaign_map oc', 'o.id = oc.offer_id');
        $this->db->join('ci_admin a_buyer', 'oc.buyer_id = a_buyer.admin_id');
        $this->db->join('ci_admin a_seller', 'o.seller_id = a_seller.admin_id');
        $this->db->where('oc.buyer_id', $this->session->userdata('admin_id'));
        $this->db->where('oc.campaign_id', NULL);
        $query = $this->db->get();
        return $query->result_array();
    }

    // Get active buying models
    public function get_buying_model()
    {
        $this->db->from('ci_buying_model');
        $this->db->where('is_active', 1);
        $query = $this->db->get();
        return $query->result_array();
    }

    // Get campaign details by campaign ID (used in editing)
    public function get_by_id($campaign_id)
    {
        $this->db->select('
            c.id AS campaign_id,
            c.name AS name,
            c.daily_budget AS daily_budget,
            c.min_bid AS min_bid,
            c.buying_model_id AS buying_model_id,
            o.name AS offer_name,
            a_seller.admin_id AS seller_id,
            CONCAT(a_seller.firstname, " ", a_seller.lastname) AS seller_name
        ');
        $this->db->from('ci_campaign c');
        $this->db->join('ci_offer_campaign_map oc', 'c.id = oc.campaign_id');
        $this->db->join('ci_offer o', 'oc.offer_id = o.id');
        $this->db->join('ci_admin a_seller', 'o.seller_id = a_seller.admin_id');
        $this->db->where('c.id', $campaign_id);
        $this->db->where('c.buyer_id', $this->session->userdata('admin_id'));
        $query = $this->db->get();
        return $query->row_array();
    }
    
    // Add a new campaign and update the corresponding offer_campaign_map record
    public function add($data, $offer_id)
    {
        $this->db->insert('ci_campaign', $data);
        $inserted_id = $this->db->insert_id();

        $this->db->where('offer_id', $offer_id);
        $this->db->where('buyer_id', $this->session->userdata('admin_id'));
        $this->db->update('ci_offer_campaign_map', array('campaign_id' => $inserted_id, 'edited_at' => today_date()));
        return $inserted_id;
    }

    // Update campaign details
    public function edit($data, $id)
    {
        $this->db->where('id', $id);
        $this->db->update('ci_campaign', $data);
        return true;
    }

    // Change campaign status (active/inactive)
    public function change_status()
    {
        $this->db->set('is_active', $this->input->post('status'));
        $this->db->where('id', $this->input->post('id'));
        $this->db->update('ci_campaign');
    }
    
    // Soft delete a campaign by setting deleted_at field
    public function delete($id)
    {
        $this->db->set('deleted_at', today_date());
        $this->db->where('id', $id);
        $this->db->update('ci_campaign');
    }

    // Get total campaigns count (without filtering)
    public function count_all_campaigns()
    {
        $this->db->from('ci_offer o');
        $this->db->join('ci_admin a_seller', 'o.seller_id = a_seller.admin_id');
        $this->db->join('ci_offer_campaign_map oc', 'o.id = oc.offer_id');
        $this->db->join('ci_campaign c', 'oc.campaign_id = c.id');
        $this->db->where('oc.buyer_id', $this->session->userdata('admin_id'));
        $this->db->where('c.deleted_at', NULL);
        return $this->db->count_all_results();
    }

    // Get count of campaigns after applying filters: custom search & date range (on c.created_at)
    public function count_filtered_campaigns($searchValue = '', $from_date = '', $to_date = '')
    {
        $this->db->select('
            o.name AS offer_name,
            CONCAT(a_seller.firstname, " ", a_seller.lastname) AS seller_name,
            c.daily_budget,
            c.min_bid,
            IFNULL(ct.impressions, 0) AS impressions, 
            IFNULL(ct.clicks, 0) AS clicks
        ');
        $this->db->from('ci_offer o');
        $this->db->join('ci_admin a_seller', 'o.seller_id = a_seller.admin_id');
        $this->db->join('ci_offer_campaign_map oc', 'o.id = oc.offer_id');
        $this->db->join('ci_campaign c', 'oc.campaign_id = c.id');
        $this->db->join("(SELECT campaign_id, 
                            SUM(CASE WHEN type='impression' THEN 1 ELSE 0 END) AS impressions, 
                            SUM(CASE WHEN type='click' THEN 1 ELSE 0 END) AS clicks 
                        FROM campaign_tracking 
                        GROUP BY campaign_id) ct", 'ct.campaign_id = c.id', 'left');

        $this->db->where('oc.buyer_id', $this->session->userdata('admin_id'));
        $this->db->where('c.deleted_at', NULL);

        // Filter by date range (ci_campaign.created_at)
        if (!empty($from_date)) {
            $this->db->where('c.created_at >=', $from_date);
        }
        if (!empty($to_date)) {
            $this->db->where('c.created_at <=', $to_date);
        }

        // Custom search filter across multiple fields
        if (!empty($searchValue)) {
            $this->db->group_start();
            $this->db->like("a_seller.firstname", $searchValue);
            $this->db->or_like("a_seller.lastname", $searchValue);
            $this->db->or_like("o.name", $searchValue);
            $this->db->or_like("c.daily_budget", $searchValue);
            $this->db->or_like("c.min_bid", $searchValue);
            $this->db->or_like("c.created_at", $searchValue);
            $this->db->group_end();
        }

        $query = $this->db->get();
        return $query->num_rows();
    }

    // Retrieve paginated and filtered campaign data
    public function get_campaigns($start, $length, $searchValue = '', $from_date = '', $to_date = '', $orderColumn = '', $orderDir = '')
    {
        $this->db->select('
            o.name AS offer_name,
            CONCAT(a_seller.firstname, " ", a_seller.lastname) AS seller_name,
            c.is_active,
            c.id AS campaign_id,
            c.daily_budget,
            c.min_bid,
            IFNULL(ct.impressions, 0) AS impressions, 
            IFNULL(ct.clicks, 0) AS clicks
        ');
        $this->db->from('ci_offer o');
        $this->db->join('ci_admin a_seller', 'o.seller_id = a_seller.admin_id');
        $this->db->join('ci_offer_campaign_map oc', 'o.id = oc.offer_id');
        $this->db->join('ci_campaign c', 'oc.campaign_id = c.id');
        $this->db->join("(SELECT campaign_id, 
                            SUM(CASE WHEN type='impression' THEN 1 ELSE 0 END) AS impressions, 
                            SUM(CASE WHEN type='click' THEN 1 ELSE 0 END) AS clicks 
                        FROM campaign_tracking 
                        GROUP BY campaign_id) ct", 'ct.campaign_id = c.id', 'left');

        $this->db->where('oc.buyer_id', $this->session->userdata('admin_id'));
        $this->db->where('c.deleted_at', NULL);

        // Apply date range filter on ci_campaign.created_at
        if (!empty($from_date)) {
            $this->db->where('c.created_at >=', $from_date);
        }
        if (!empty($to_date)) {
            $this->db->where('c.created_at <=', $to_date);
        }

        // Apply custom search filter across multiple fields
        if (!empty($searchValue)) {
            $this->db->group_start();
            $this->db->like("a_seller.firstname", $searchValue);
            $this->db->or_like("a_seller.lastname", $searchValue);
            $this->db->or_like("o.name", $searchValue);
            $this->db->or_like("c.daily_budget", $searchValue);
            $this->db->or_like("c.min_bid", $searchValue);
            $this->db->or_like("c.created_at", $searchValue);
            $this->db->group_end();
        }

        // Apply ordering if provided
        if (!empty($orderColumn) && !empty($orderDir)) {
            $this->db->order_by($orderColumn, $orderDir);
        }

        // Apply limit for pagination
        $this->db->limit($length, $start);
        $query = $this->db->get();
        return $query->result_array();
    }
}
