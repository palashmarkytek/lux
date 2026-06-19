<?php defined('BASEPATH') or exit('No direct script access allowed');

class Ads_model extends CI_Model
{
    // Get campaigns associated with the current buyer
    public function get_campaign()
    {
        $this->db->select('c.name, c.id');
        $this->db->from('ci_campaign c');
        $this->db->join('ci_offer_campaign_map oc', 'oc.campaign_id = c.id');
        $this->db->where('c.is_active', 1);
        $this->db->where('oc.buyer_id', $this->session->userdata('admin_id'));
        return $this->db->get()->result_array();
    }

    // Get active call-to-action records
    public function get_call_to_action()
    {
        $this->db->from('ci_call_to_action');
        $this->db->where('is_active', 1);
        return $this->db->get()->result_array();
    }

    // Get a single ad by ID
    public function get_by_id($ad_id)
    {
        $this->db->select('
            a.*,
            c.name AS campaign_name,
            COALESCE(cta.name, "") AS call_name
        ');
        $this->db->from('ci_ad a');
        $this->db->join('ci_campaign c', 'a.campaign_id = c.id');
        $this->db->join('ci_call_to_action cta', 'a.call_to_action_id = cta.id', 'left');
        $this->db->where('a.id', $ad_id);
        return $this->db->get()->row_array();
    }

    // Insert a new ad record
    public function add($data)
    {
        $this->db->insert('ci_ad', $data);
        return $this->db->insert_id();
    }

    // Insert a new ad review comment
    public function add_comment($data)
    {
        $this->db->insert('ad_review_comment', $data);
        return $this->db->insert_id();
    }

    // Update an existing ad
    public function edit($data, $id)
    {
        $this->db->where('id', $id);
        $this->db->update('ci_ad', $data);
        return true;
    }

    // Toggle the ad's active status
    public function change_status()
    {
        $this->db->set('is_active', $this->input->post('status'));
        $this->db->where('id', $this->input->post('id'));
        $this->db->update('ci_ad');
    }

    // Soft-delete an ad by setting the deleted_at field
    public function delete($id)
    {
        $this->db->set('deleted_at', today_date());
        $this->db->where('id', $id);
        $this->db->update('ci_ad');
    }

    // Get ad review details along with its comments
    public function get_ad_review_details($ad_id)
    {
        $this->db->select('
            a.display_id,
            a.ad_posted_url,
            a.final_url,
            a.name AS ad_name,
            a.template_id,
            o.is_review AS auto_review,
            a.is_review,
            COALESCE(call.name, "") AS call_name
        ');
        $this->db->from('ci_ad a');
        $this->db->join('ci_campaign c', 'a.campaign_id = c.id');
        $this->db->join('ci_offer_campaign_map oc', 'c.id = oc.campaign_id');
        $this->db->join('ci_offer o', 'oc.offer_id = o.id');
        $this->db->join('ci_call_to_action call', 'a.call_to_action_id = call.id', 'left');
        $this->db->where('a.id', $ad_id);
        $ad_details = $this->db->get()->row_array();

        if ($ad_details) {
            $this->db->select('
                arc.comment,
                arc.created_at AS comment_date,
                CONCAT(admin.firstname, " ", admin.lastname) AS commenter_name
            ');
            $this->db->from('ad_review_comment arc');
            $this->db->join('ci_admin admin', 'arc.admin_id = admin.admin_id');
            $this->db->where('arc.ad_id', $ad_id);
            $ad_details['comments'] = $this->db->get()->result_array();
        }
        return $ad_details;
    }

    // Get paginated ad records with date range and keyword filtering
    public function get_all_paginated($campaign_id = null, $from_date = null, $to_date = null, $search = null, $start = null, $length = null, $order = null)
    {
        $this->db->select('
            a.id AS ad_id,
            a.name AS ad_name,
            a.is_submit_for_review,
            a.is_review,
            a.is_active,
            a.created_at,
            CONCAT(seller.firstname, " ", seller.lastname) AS seller_name,
            o.name AS offer_name,
            o.is_review AS auto_review
        ');
        $this->db->from('ci_ad a');
        $this->db->join('ci_campaign c', 'a.campaign_id = c.id');
        $this->db->join('ci_offer_campaign_map oc', 'c.id = oc.campaign_id');
        $this->db->join('ci_offer o', 'oc.offer_id = o.id');
        $this->db->join('ci_admin seller', 'o.seller_id = seller.admin_id');

        if ($this->session->has_userdata('is_buyer')) {
            $this->db->where('oc.buyer_id', $this->session->userdata('admin_id'));
        }
        if ($this->session->has_userdata('is_seller')) {
            $this->db->where('o.seller_id', $this->session->userdata('admin_id'));
            $this->db->where('a.is_submit_for_review', 1);
        }
        if ($campaign_id) {
            $this->db->where('a.campaign_id', $campaign_id);
        }
        if ($this->session->userdata('filter_buyer') != '') {
            $this->db->where('a.admin_id', $this->session->userdata('filter_buyer'));
        }
        $this->db->where('a.deleted_at', NULL);

        // Date filtering on created_at field
        if (!empty($from_date) && !empty($to_date)) {
            $this->db->where("DATE(a.created_at) BETWEEN '" . $this->db->escape_str($from_date) . "' AND '" . $this->db->escape_str($to_date) . "'");
        } elseif (!empty($from_date)) {
            $this->db->where("DATE(a.created_at) >=", $from_date);
        } elseif (!empty($to_date)) {
            $this->db->where("DATE(a.created_at) <=", $to_date);
        }

        // Keyword search across multiple fields
        if (!empty($search['value'])) {
            $this->db->group_start();
            $this->db->like('a.name', $search['value']);
            $this->db->or_like('seller.firstname', $search['value']);
            $this->db->or_like('seller.lastname', $search['value']);
            $this->db->or_like('o.name', $search['value']);
            $this->db->or_like('a.created_at', $search['value']);
            $this->db->group_end();
        }

        // Ordering (mapping DataTables column index to database fields)
        if (!empty($order)) {
            $columns = array('a.name', 'seller.firstname', 'o.name', 'a.created_at');
            $order_column = isset($columns[$order[0]['column']]) ? $columns[$order[0]['column']] : 'a.id';
            $order_dir = $order[0]['dir'];
            $this->db->order_by($order_column, $order_dir);
        } else {
            $this->db->order_by('a.id', 'desc');
        }
        if ($length && $start) {
            $this->db->limit($length, $start);
        }
        return $this->db->get()->result_array();
    }
}
