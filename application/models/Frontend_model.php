<?php defined('BASEPATH') or exit('No direct script access allowed');

class Frontend_model extends CI_Model
{
    public function get_ad_details($display_id)
    {
        $this->db->select('
            a.*,
            c.name AS campaign_name,
            COALESCE(cta.name, "") AS call_name
        ');
        $this->db->from('ci_ad a');
        $this->db->join('ci_campaign c', 'a.campaign_id = c.id');
        $this->db->join('ci_call_to_action cta', 'a.call_to_action_id = cta.id', 'left');  // Use a left join
        $this->db->where('a.display_id', $display_id);
        $this->db->where('a.is_active', 1);
        $query = $this->db->get();
        return $query->row_array();

    }
   
    public function get_random_ad_by_campaign($display_id)
{
    $this->db->select('
        a.*,
        c.name AS campaign_name,
        COALESCE(cta.name, "") AS call_name
    ');
    $this->db->from('ci_ad a');
    $this->db->join('ci_campaign c', 'a.campaign_id = c.id');
    $this->db->join('ci_call_to_action cta', 'a.call_to_action_id = cta.id', 'left');  // Use a left join
    $this->db->join('ci_offer_campaign_map ocm', 'a.campaign_id = ocm.campaign_id', 'left'); // Join on campaign_id
    $this->db->where('a.is_active', 1);  // Ensure ads are active
    $this->db->where('ocm.display_id', $display_id);  // Correct reference to display_id
    $this->db->order_by('RAND()');  // Order randomly
    $this->db->limit(1);  // Limit to 1 result
    $query = $this->db->get();
    return $query->row_array();  // Return a single random ad
}



}
