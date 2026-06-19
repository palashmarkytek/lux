<?php if (!defined('BASEPATH')) {
	exit('No direct script access allowed');
}

function send_email($client_id, $to = '', $subject = '', $body = '', $attachment = '', $cc = '', $project_id = null)
{
	
	$controller = &get_instance();
	$settings = get_general_settings();

	// Check if settings are loaded correctly
	if (!$settings) {
		log_message('error', 'SMTP settings not found.');
		return false;
	}

	$config = [
		'protocol' => 'smtp',
		'smtp_host' => $settings['smtp_host'],
		'smtp_port' => $settings['smtp_port'],
		'smtp_user' => $settings['smtp_user'],
		'smtp_pass' => $settings['smtp_pass'],
		'mailtype' => 'html',
		'charset' => 'utf-8',
		'newline' => "\r\n",
		'smtp_timeout' => '30',
		'smtp_crypto' => 'ssl',
		'wordwrap' => true,
	];

	$controller->load->library('email');
	$controller->email->initialize($config);

	$controller->email->from($settings['email_from'], $settings['application_name']);
	$controller->email->to($to);
	$controller->email->subject($subject);
	$controller->email->message(email_template($settings, $body)); // Assuming this function returns the body with template formatting

	if ($cc != '') {
		$controller->email->cc($cc);
	}

	// Check and attach file if necessary
	if ($attachment != '') {
		$attachment_path = base_url() . "your_file_path/" . $attachment;
		if (file_exists($attachment_path)) {
			$controller->email->attach($attachment_path);
		} else {
			log_message('error', 'Attachment file not found: ' . $attachment_path);
		}
	}

	// Try to send the email
	$status = false;
	if ($controller->email->send()) {
		$status = true;
	} else {
		log_message('error', 'Email sending failed. Debugger info: ' . $controller->email->print_debugger());
	}

	// Log the notification in the database
	$data = [
		'to_address' => $to,
		'subject' => $subject,
		'contect' => $body,
		'status' => $status,
		'admin_id' => $controller->session->userdata('admin_id'),
		'vendor_id' => $controller->session->userdata('vendor_id'),
		'added_at' => today_date(), // Assuming `today_date()` returns the current date
	];

	$controller->db->insert('ci_notification_log', $data);

	return $status;
}

function email_template($settings, $content)
{
	return '<!DOCTYPE html>
			<html lang="en">
			<head>
				<title>' . $settings['application_name'] . '</title>
				<meta charset="UTF-8">
				<meta name="viewport" content="width=device-width, initial-scale=1.0">
				<style>
					body {
						font-family: Arial, sans-serif;
						background-color: #f9f9f9;
						margin: 0;
						padding: 0;
						color: #333;
					}
					.container {
						width: 100%;
						max-width: 600px;
						margin: 0 auto;
						background-color: #ffffff;
						padding: 20px;
						border-radius: 8px;
						box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
					}
					.header {
						padding: 10px;
						text-align: center;
						border-radius: 8px 8px 0 0;
					}
					.content {
						margin: 20px 0;
						line-height: 1.6;
					}
					.content a {
						color: #007BFF;
						text-decoration: none;
					}
					.footer {
						text-align: center;
						font-size: 12px;
						color: #777;
						margin-top: 20px;
					}
				</style>
			</head>
			<body>
				<div class="container">
					<div class="header">
						<img src="' . base_url('assets/img/9d560d8da40a9b05281f3ff5b752ca68.png') . '">
					</div>
					<div class="content">' . $content . '</div>
					<div class="footer">
						<p>&copy; ' . date('Y') . ' ' . $settings['application_name'] . '. All rights reserved.</p>
					</div>
				</div>
			</body>
			</html>';
	exit;
}

if (!function_exists('getTemplate')) {
	function getTemplate($slug)
	{
		$ci = &get_instance();
		$ci->db->select('*');
		$ci->db->from('ci_email_templates');
		$ci->db->where('slug', $slug);
		$ci->db->where('vendor_id', $ci->session->userdata('vendor_id'));
		$query = $ci->db->get();
		return $query->row_array();
	}
}

if (!function_exists('getUserDetails')) {
	function getUserDetails($admin_id)
	{
		$ci = &get_instance();
		$ci->db->select('*');
		$ci->db->from('ci_admin');
		$ci->db->where('admin_id', $admin_id);
		$query = $ci->db->get();
		return $query->row_array();
	}
}


