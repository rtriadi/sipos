<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('session');
        $this->load->helper('url');
        $this->load->library('form_validation');
    }

    public function index()
    {
        if ($this->session->userdata('logged_in')) {
            $this->_redirect_by_role();
        }
        redirect('auth/login');
    }

    public function login()
    {
        if ($this->session->userdata('logged_in')) {
            $this->_redirect_by_role();
        }

        if ($this->input->post()) {
            $this->form_validation->set_rules('username', 'Username', 'required');
            $this->form_validation->set_rules('password', 'Password', 'required');

            if ($this->form_validation->run()) {
                $username = $this->input->post('username');
                $password = $this->input->post('password');

                $user = $this->User_model->verify_password($username, $password);

                if ($user) {
                    $session_data = array(
                        'id_user' => $user->id_user,
                        'username' => $user->username,
                        'nama_lengkap' => $user->nama_lengkap,
                        'role' => $user->role,
                        'logged_in' => true
                    );
                    $this->session->set_userdata($session_data);
                    $this->_redirect_by_role();
                } else {
                    $data['error'] = 'Username atau password salah';
                }
            }
        }

        $data['title'] = 'Login - SIPOS';
        $this->load->view('auth/login', $data);
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth/login');
    }

    private function _redirect_by_role()
    {
        $role = $this->session->userdata('role');
        if ($role === 'admin') {
            redirect('admin/dashboard');
        } else {
            redirect('pegawai/dashboard');
        }
    }
}
