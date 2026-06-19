<?php defined('BASEPATH') or exit('No direct script access allowed');

class Login extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('mailer');
        $this->load->model('admin/login_model', 'login_model');
    }

    public function index()
    {
        if ($this->session->has_userdata('is_admin_login')) {
			$this->session->unset_userdata('errors');
            redirect('admin/dashboard');
        } else {
            if ($this->input->post('submit')) {

                $this->form_validation->set_rules('email', 'Email', 'trim|required');
                $this->form_validation->set_rules('password', 'Password', 'trim|required');

                if ($this->form_validation->run() == false) {
                    $data = [
                        'errors' => validation_errors(),
                    ];
                    $this->session->set_flashdata('error', $data['errors']);
                    redirect(base_url('admin/login'), 'refresh');
                } else {
                    $data = [
                        'email'    => $this->input->post('email'),
                        'password' => $this->input->post('password'),
                    ];
                    $result = $this->login_model->login($data);

                    if ($result) {
                        if ($result['is_active'] == 0) {
                            $this->session->set_flashdata('error', 'Account is disabled by Admin!');
                            redirect(base_url('admin/login'));
                            exit();
                        }

                        if ($result['admin_role_id']==1 || $result['admin_role_id']==2) {
                            $admin_data = [
                                'admin_id'       => $result['admin_id'],
                                'vendor_id'      => $result['vendor_id'],
                                'username'       => $result['admin_role_title'],
                                'firstname'      => $result['firstname'],
                                'lastname'       => $result['lastname'],
                                'admin_role_id'  => $result['admin_role_id'],
                                'admin_role'     => $result['admin_role_title'],
                            ];

							if($result['admin_role_id']==1 && $result['vendor_id']==0){
								$admin_data['is_supper'] = 1;
							}

                            $this->session->set_userdata($admin_data);

                            redirect(base_url('admin/dashboard'), 'refresh');

                        }else{
							$this->session->set_flashdata('error', 'You are not a Admin!');
							redirect(base_url('admin/login'));
                            exit();
						}
                    } else {
                        $this->session->set_flashdata('errors', 'Invalid Username or Password!');
                        redirect(base_url('admin/login'));
                    }
                }
            } else {
                $data['title']    = 'Login';
                $data['navbar']   = false;
                $data['sidebar']  = false;
                $data['footer']   = false;
                $data['bg_cover'] = true;

                $this->load->view('admin/includes/_header', $data);
                $this->load->view('admin/login/login');
                $this->load->view('admin/includes/_footer', $data);
            }
        }
    }

	public function verify(){

		$verification_id = $this->uri->segment(4);
		$result = $this->login_model->email_verification($verification_id);
		if($result){
			$this->session->set_flashdata('success', 'Your email has been verified, you can now login.');
			redirect(base_url('admin/login'));
		}
		else{
			$this->session->set_flashdata('success', 'The url is either invalid or you already have activated your account.');	
			redirect(base_url('admin/login'));
		}	
	}

	//--------------------------------------------------		
	public function forgot_password(){

		if($this->input->post('submit')){
			//checking server side validation
			$this->form_validation->set_rules('email', 'Email', 'valid_email|trim|required');
			if ($this->form_validation->run() == FALSE) {
				$data = array(
					'errors' => validation_errors()
				);
				$this->session->set_flashdata('errors', $data['errors']);
				redirect(base_url('admin/login/forget_password'),'refresh');
			}

			$email = $this->input->post('email');
			$response = $this->login_model->check_user_mail($email);

			if($response){

				$rand_no = rand(0,1000);
				$pwd_reset_code = md5($rand_no.$response['admin_id']);
				$this->login_model->update_reset_code($pwd_reset_code, $response['admin_id']);
				
				// --- sending email
				$to = $response['email'];
				$mail_data= array(
					'fullname' => $response['firstname'].' '.$response['lastname'],
					'reset_link' => base_url('admin/login/reset_password/'.$pwd_reset_code)
				);
				$this->mailer->mail_template($to,'forget-password',$mail_data);

				if($email){
					$this->session->set_flashdata('success', 'We have sent instructions for resetting your password to your email');

					redirect(base_url('admin/login/forgot_password'));
				}
				else{
					$this->session->set_flashdata('error', 'There is the problem on your email');
					redirect(base_url('admin/login/forgot_password'));
				}
			}
			else{
				$this->session->set_flashdata('error', 'The Email that you provided are invalid');
				redirect(base_url('admin/login/forgot_password'));
			}
		}
		else{

			$data['title'] = 'Forget Password';
			$data['navbar'] = false;
			$data['sidebar'] = false;
			$data['footer'] = false;
			$data['bg_cover'] = true;

			$this->load->view('admin/includes/_header', $data);
			$this->load->view('admin/login/forget_password');
			$this->load->view('admin/includes/_footer', $data);
		}
	}

	//----------------------------------------------------------------		
	public function reset_password($id=0){

		// check the activation code in database
		if($this->input->post('submit')){
			$this->form_validation->set_rules('password', 'Password', 'trim|required|min_length[5]');
			$this->form_validation->set_rules('confirm_password', 'Password Confirmation', 'trim|required|matches[password]');

			if ($this->form_validation->run() == FALSE) {
				$data = array(
					'errors' => validation_errors()
				);

				$this->session->set_flashdata('reset_code', $id);
				$this->session->set_flashdata('errors', $data['errors']);
				redirect($_SERVER['HTTP_REFERER'], 'refresh');
			}

			else{
				$new_password = password_hash($this->input->post('password'), PASSWORD_BCRYPT);
				$this->login_model->reset_password($id, $new_password);
				$this->session->set_flashdata('success','New password has been Updated successfully.Please login below');
				redirect(base_url('admin/login/login'));
			}
		}
		else{
			$result = $this->login_model->check_password_reset_code($id);

			if($result){

				$data['title'] = 'Reseat Password';
				$data['reset_code'] = $id;
				$data['navbar'] = false;
				$data['sidebar'] = false;
				$data['footer'] = false;
				$data['bg_cover'] = true;

				$this->load->view('admin/includes/_header', $data);
				$this->load->view('admin/login/reset_password');
				$this->load->view('admin/includes/_footer', $data);

			}
			else{
				$this->session->set_flashdata('error','Password Reset Code is either invalid or expired.');
				redirect(base_url('admin/login/forgot_password'));
			}
		}
	}
    public function logout()
    {
        $this->session->sess_destroy();
        redirect(base_url('admin/login'), 'refresh');
    }

} // end class
