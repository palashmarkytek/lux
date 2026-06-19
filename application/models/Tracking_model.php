<?php defined('BASEPATH') or exit('No direct script access allowed');
class Tracking_model extends CI_Model
{
    // Fetch filtered data with pagination, ordering, and extra filters
    public function get_all_data($campaign_id, $start, $length, $search, $order, $columns, $min_date = '', $max_date = '', $custom_search = '')
    {
        $this->db->select('ct.id, ct.campaign_id, ct.type, ct.utm_campaign, ct.utm_source, ct.s1, ct.s2, ct.ip, ct.added_date, c.name AS campaign_name');
        $this->db->from('campaign_tracking ct');
        $this->db->join('ci_campaign c', 'ct.campaign_id = c.id', 'left');

        if (!empty($campaign_id)) {
            $this->db->where('ct.campaign_id', $campaign_id);
            $this->db->where('ct.type', $this->session->userdata('filter_type'));
        }

        // Apply search filter (using either DataTables default or our custom search)
        if (!empty($search) || !empty($custom_search)) {
            $search_term = !empty($custom_search) ? $custom_search : $search;
            $this->db->group_start();
            $this->db->like('ct.campaign_id', $search_term);
            $this->db->or_like('ct.type', $search_term);
            $this->db->or_like('ct.utm_campaign', $search_term);
            $this->db->or_like('ct.utm_source', $search_term);
            $this->db->or_like('ct.s1', $search_term);
            $this->db->or_like('ct.s2', $search_term);
            $this->db->or_like('ct.ip', $search_term);
            $this->db->or_like('ct.added_date', $search_term);
            $this->db->group_end();
        }

        // Apply date filters if provided
        if (!empty($min_date)) {
            $this->db->where('ct.added_date >=', $min_date);
        }
        if (!empty($max_date)) {
            $this->db->where('ct.added_date <=', $max_date);
        }

        // Apply ordering (adjust the column mapping as needed)
        if (!empty($order)) {
            $orderColumnIndex = $order[0]['column'];
            $orderDir         = $order[0]['dir'];
            $orderColumnName  = $columns[$orderColumnIndex]['data'];
            $this->db->order_by('ct.' . $orderColumnName, $orderDir);
        } else {
            $this->db->order_by('ct.added_date', 'DESC');
        }

        // Apply pagination limit
        if ($length != -1) {
            $this->db->limit($length, $start);
        }

        $query = $this->db->get();
        return $query->result_array();
    }

    // Total record count without filters
    public function get_count_all($campaign_id)
    {
        $this->db->from('campaign_tracking ct');
        if (!empty($campaign_id)) {
            $this->db->where('ct.campaign_id', $campaign_id);
            $this->db->where('ct.type', $this->session->userdata('filter_type'));
        }
        return $this->db->count_all_results();
    }

    // Total record count with filtering
    public function get_count_filtered($campaign_id, $search, $min_date = '', $max_date = '', $custom_search = '')
    {
        $this->db->from('campaign_tracking ct');
        if (!empty($campaign_id)) {
            $this->db->where('ct.campaign_id', $campaign_id);
            $this->db->where('ct.type', $this->session->userdata('filter_type'));
        }
        if (!empty($search) || !empty($custom_search)) {
            $search_term = !empty($custom_search) ? $custom_search : $search;
            $this->db->group_start();
            $this->db->like('ct.campaign_id', $search_term);
            $this->db->or_like('ct.type', $search_term);
            $this->db->or_like('ct.utm_campaign', $search_term);
            $this->db->or_like('ct.utm_source', $search_term);
            $this->db->or_like('ct.s1', $search_term);
            $this->db->or_like('ct.s2', $search_term);
            $this->db->or_like('ct.ip', $search_term);
            $this->db->or_like('ct.added_date', $search_term);
            $this->db->group_end();
        }
        if (!empty($min_date)) {
            $this->db->where('ct.added_date >=', $min_date);
        }
        if (!empty($max_date)) {
            $this->db->where('ct.added_date <=', $max_date);
        }
        return $this->db->count_all_results();
    }
}
