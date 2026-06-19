<?php
class Whatsapp_lib {

    private $api_url;
    private $access_token;

    public function __construct() {
        $this->ci =& get_instance();
        $this->ci->load->config('whatsapp_api');
        $this->api_url = $this->ci->config->item('whatsapp_api_url');
        $this->access_token = $this->ci->config->item('access_token');
    }

    public function send_message($to, $message) {
        $data = array(
            'messaging_product' => 'whatsapp',
            'to' => $to,
            'type' => 'text',
            'text' => array(
                'body' => $message
            )
        );

        $headers = array(
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->access_token
        );

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->api_url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        $response = curl_exec($ch);
        if ($response === false) {
            $error = 'Curl error: ' . curl_error($ch);
            curl_close($ch);
            return $error;
        }

        curl_close($ch);
        return $response;
    }
}
