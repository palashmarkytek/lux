<?php defined('BASEPATH') or exit('No direct script access allowed');

class Api extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Api_model', 'api_model');
    }

    // Helper function to perform URL-safe Base64 encoding
    private function base64UrlEncode($data) {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    // Endpoint to handle POST request
    public function track_click()
    {
        // Set CORS Headers to allow cross-origin requests
        header("Access-Control-Allow-Origin: *"); // Restrict to your frontend domain for security
        header("Access-Control-Allow-Headers: Authorization, Content-Type");
        header("Access-Control-Allow-Methods: POST, OPTIONS");
        header('Content-Type: application/json');

        // Handle Preflight OPTIONS Request for CORS
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit;
        }

        // Fetch POST data (handles both form-data and JSON input)
        $postData = $this->input->post() ?: json_decode(file_get_contents("php://input"), true);

        // Validate and sanitize inputs
        $display_id = isset($postData['id']) ? filter_var($postData['id'], FILTER_SANITIZE_STRING) : null;
        $data = isset($postData['data']) ? filter_var($postData['data'], FILTER_SANITIZE_STRING) : null;
        $type = isset($postData['type']) ? filter_var($postData['type'], FILTER_SANITIZE_STRING) : null;

        if (!$display_id) {
            return $this->_send_response(400, "Invalid or missing display_id.", $type);
        }
        if (!$type) {
            return $this->_send_response(400, "Invalid or missing type.", $type);
        }

        // Retrieve campaign_id and final_url from ci_ad
        $adData = $this->api_model->get_ad_data($display_id);
        if (!$adData) {
            return $this->_send_response(404, "No campaign found for the provided display_id.", $type);
        }
        
        // Generate a unique identifier; note that using only the date may not be ideal for uniqueness.
        $uuid = $this->base64UrlEncode(date('Y-m-d H:i:s'));
        $campaign_id = $adData['campaign_id'];
        $final_url = $adData['final_url'] . '?id=' . $uuid;
 
        // Insert click or impression event
        $updated = $this->api_model->insert_campaign($campaign_id, $data, $type, $uuid, $adData['id']);

        if ($updated) {
            return $this->_send_response(200, ucfirst($type) . " recorded successfully.", trim($type), ["href" => $final_url]);
        }

        return $this->_send_response(500, "Failed to record $type. Campaign might be inactive.", trim($type));
    }

    // Private function for consistent JSON responses
    private function _send_response($status_code, $message, $type = null, $data = null)
    {
        $response = [
            'status'  => in_array($status_code, [200, 201]) ? 'success' : 'error',
            'message' => $message,
            'type'    => $type
        ];

        if ($type === 'click' && $data !== null) {
            $response['data'] = $data;
        }

        $this->output
            ->set_content_type('application/json')
            ->set_status_header($status_code)
            ->set_output(json_encode($response, JSON_PRETTY_PRINT));
        
    }

    public function post_back($uuid)
    {
        // Set CORS Headers to allow cross-origin requests
        header("Access-Control-Allow-Origin: *"); // Restrict to your frontend domain for security
        header("Access-Control-Allow-Headers: Authorization, Content-Type");
        header("Access-Control-Allow-Methods: POST, OPTIONS");
        header('Content-Type: application/json');

        // Handle Preflight OPTIONS Request for CORS
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit;
        }

        // Retrieve tracking data for the given uuid
        $trackData = $this->api_model->get_track_data($uuid);

        // If no tracking data is found, return an error including the (empty) $trackData value
        if (!$uuid) {
            return $this->_send_response(500, "No tracking data found for uuid: $uuid.", 'postback', $trackData);
        }

        if (isset($trackData['buying_model_id']) && $trackData['buying_model_id'] == 2) {
            $this->db->where('id', $trackData['ctid']);
            $this->db->update('campaign_tracking', array('postback' => 1));
            return $this->_send_response(200, $uuid . " recorded successfully.");
        } else {
            return $this->_send_response(500, "Failed to record $uuid. $uuid might be wrong.");
        }
    }
}
