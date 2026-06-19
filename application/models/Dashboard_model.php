<?php
class Dashboard_model extends CI_Model
{

    public function getMonthlyCounts() {
        $sql = "
            WITH RECURSIVE months AS (
              -- Start with the current month
              SELECT 
                0 AS n,
                DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 0 MONTH), '%M') AS month_name,
                DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 0 MONTH), '%Y-%m-01') AS month_start
              UNION ALL
              -- Recursively add the previous months until we have 12 total months
              SELECT 
                n + 1,
                DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL n + 1 MONTH), '%M'),
                DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL n + 1 MONTH), '%Y-%m-01')
              FROM months
              WHERE n < 11
            ),
            agg AS (
              -- Aggregate impressions and clicks grouped by month_start
              SELECT 
                DATE_FORMAT(ct.added_date, '%Y-%m-01') AS month_start,
                SUM(CASE WHEN ct.type = 'impression' THEN 1 ELSE 0 END) AS impressions,
                SUM(CASE WHEN ct.type = 'click' THEN 1 ELSE 0 END) AS clicks
              FROM campaign_tracking ct
              JOIN ci_offer_campaign_map ocm ON ct.campaign_id = ocm.campaign_id
              JOIN ci_offer o ON ocm.offer_id = o.id
              WHERE o.seller_id = ? 
                AND ct.added_date >= DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 11 MONTH), '%Y-%m-01')
              GROUP BY month_start
            )
            SELECT 
              m.month_name,
              COALESCE(a.impressions, 0) AS impressions,
              COALESCE(a.clicks, 0) AS clicks
            FROM months m
            LEFT JOIN agg a ON m.month_start = a.month_start
            ORDER BY m.month_start DESC
        ";

        $query = $this->db->query($sql, array($this->session->userdata('admin_id')));
        return $query->result_array();
    }

    public function getLast10DaysData()
    {
        // Ensure $admin_id is an integer to prevent SQL injection.
        $admin_id = (int) $this->session->userdata('admin_id');
        
        $sql = "
            WITH RECURSIVE days AS (
                -- Generate a list of dates: today and the previous 9 days (total 10 days)
                SELECT CURDATE() AS dt
                UNION ALL
                SELECT DATE_SUB(dt, INTERVAL 1 DAY)
                FROM days
                WHERE dt > CURDATE() - INTERVAL 9 DAY
            ),
            agg AS (
                -- Aggregate tracking data per day:
                -- impressions: count rows where type = 'impression'
                -- revenue: sum the campaign's min_bid for each click
                SELECT 
                    DATE(ct.added_date) AS dt,
                    SUM(CASE WHEN ct.type = 'impression' THEN 1 ELSE 0 END) AS impressions,
                    SUM(CASE WHEN ct.type = 'click' THEN c.min_bid ELSE 0 END) AS revenue
                FROM campaign_tracking ct
                JOIN ci_offer_campaign_map ocm ON ct.campaign_id = ocm.campaign_id
                JOIN ci_offer o ON ocm.offer_id = o.id
                JOIN ci_campaign c ON ct.campaign_id = c.id
                WHERE o.seller_id = {$admin_id}
                  AND ct.added_date >= CURDATE() - INTERVAL 9 DAY
                GROUP BY DATE(ct.added_date)
            )
            SELECT 
                DATE_FORMAT(d.dt, '%d/%m') AS date,
                COALESCE(a.impressions, 0) AS impressions,
                COALESCE(a.revenue, 0) AS revenue
            FROM days d
            LEFT JOIN agg a ON d.dt = a.dt
            ORDER BY d.dt DESC
        ";
        
        $query = $this->db->query($sql);
        return $query->result_array();
    }
}
