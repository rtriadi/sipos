<?php
defined('BASEPATH') or exit('No direct script access allowed');

class MY_Controller extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('url');
    }

    protected function check_login()
    {
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
    }

    protected function check_admin()
    {
        $this->check_login();
        if ($this->session->userdata('role') !== 'admin') {
            show_error('Akses ditolak. Hanya admin yang dapat mengakses halaman ini.', 403);
        }
    }

    protected function get_user_data()
    {
        return array(
            'id_user' => $this->session->userdata('id_user'),
            'username' => $this->session->userdata('username'),
            'nama_lengkap' => $this->session->userdata('nama_lengkap'),
            'role' => $this->session->userdata('role')
        );
    }

    /**
     * Load view with layout
     * @param string $view
     * @param array $data
     * @param bool $return
     * @return string|void
     */
    protected function load_view($view, $data = [], $return = false)
    {
        if ($return) {
            return $this->load->view($view, $data, true);
        }
        $this->load->view($view, $data);
    }

    /**
     * Set flash message
     * @param string $type
     * @param string $message
     */
    protected function set_flash_message($type, $message)
    {
        $this->session->set_flashdata($type, $message);
    }

    /**
     * Redirect with flash message
     * @param string $url
     * @param string $type
     * @param string $message
     */
    protected function redirect_with_message($url, $type = 'success', $message = '')
    {
        if ($message) {
            $this->set_flash_message($type, $message);
        }
        redirect($url);
    }
}

class Admin_Controller extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->check_admin();
        $this->load->helper('admin_menu');
    }
}

class Pegawai_Controller extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->check_login();
    }
}
