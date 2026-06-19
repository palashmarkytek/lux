<?php defined('BASEPATH') or exit('No direct script access allowed');

class Api_model extends CI_Model
{
    public function get_ad_data($display_id)
    {
        $this->db->select('campaign_id, final_url,id');
        $this->db->from('ci_ad');
        $this->db->where('display_id', $display_id);
        $query = $this->db->get();
        return $query->row_array(); // Return as an associative array
    }
    public function get_track_data($uuid)
    {
        $this->db->select('ct.*,c.*,ct.id as ctid,');
        $this->db->from('campaign_tracking as ct');
        $this->db->join('ci_campaign c', 'c.id = ct.campaign_id');
        $this->db->where('ct.uuid', $uuid);
        $this->db->where('ct.postback', 0);
        $query = $this->db->get();
        return $query->row_array(); // Return as an associative array
    }

    public function insert_campaign($campaign_id, $data, $type, $display_id, $adid)
    {
        // Ensure the data is correctly formatted (replace `;` with `&`)
        $data = str_replace(';', '&', $data);

        // Convert the query string into an associative array
        parse_str($data, $parsedData);

        // Filter only the required fields
        $allowedFields = ['utm_campaign', 'utm_source', 's1', 's2'];
        $filteredData = array_intersect_key($parsedData, array_flip($allowedFields));

        // Get user IP
        $ip = $this->input->ip_address();

        // Ignore localhost IPs
        if ($ip === '127.0.0.1' || $ip === '::1') {
            return false; // Stop execution, no database insert
        }

        // Validate type (ensure it's either 'click' or 'impression')

        $validTypes = ['click', 'impression'];
        $type = in_array(trim($type), $validTypes) ? $type : 'impression';

        // **Ignore duplicate impressions within the last hour**
        if ($type === 'impression') {
            $oneHourAgo = date('Y-m-d H:i:s', strtotime('-1 hour'));

            $this->db->where('campaign_id', $campaign_id)
                ->where('ip', $ip)
                ->where('type', 'impression')
                ->where('added_date >=', $oneHourAgo);

            if ($this->db->count_all_results('campaign_tracking') > 0) {
                return false; // Duplicate impression found, ignore insert
            }
        }

        // Prepare the data array for insertion
        $insertData = [
            'campaign_id' => $campaign_id,
            'uuid' => $display_id,
            'adid' => $adid,
            'type' => $type,
            'utm_campaign' => $filteredData['utm_campaign'] ?? null,
            'utm_source' => $filteredData['utm_source'] ?? null,
            's1' => $filteredData['s1'] ?? null,
            's2' => $filteredData['s2'] ?? null,
            'ip' => $ip,
            'added_date' => date('Y-m-d H:i:s') // Store the current timestamp
        ];

        // Insert data into the campaign_tracking table
        return $this->db->insert('campaign_tracking', $insertData);
    }


}