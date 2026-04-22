<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
    }

    public function login()
    {
        if ($this->session->userdata('admin_logged_in')) {
            redirect('/');
        }

        if ($this->input->post()) {
            $this->form_validation->set_rules('username', 'Username', 'required|trim');
            $this->form_validation->set_rules('password', 'Password', 'required');

            if ($this->form_validation->run()) {
                $username = $this->input->post('username', TRUE);
                $password = $this->input->post('password');
                $user     = $this->User_model->get_by_username($username);

                if ($user && password_verify($password, $user->password)) {
                    $this->session->set_userdata([
                        'admin_logged_in' => TRUE,
                        'admin_id'        => $user->id,
                        'admin_username'  => $user->username,
                        'admin_role'      => $user->role,
                    ]);
                    redirect('/');
                } else {
                    $this->session->set_flashdata('error', 'Invalid username or password.');
                }
            }
        }

        $this->load->view('auth/login');
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('login');
    }

    public static function is_logged_in()
    {
        $CI =& get_instance();
        if (!$CI->session->userdata('admin_logged_in')) {
            redirect('login');
        }
    }
}
