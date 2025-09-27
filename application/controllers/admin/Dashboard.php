<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Berkas_model');
        $this->load->model('User_model');
        $this->load->model('Tracking_model');
        $this->load->model('Tahap_model');
        $this->load->model('Jenis_model');
    }

    public function index()
    {
        $data['title'] = 'Dashboard Admin - SIPOS';
        $data['user'] = $this->get_user_data();

        // Get statistics
        $data['berkas_stats'] = $this->Berkas_model->get_berkas_statistics();
        $data['tracking_stats'] = $this->Tracking_model->get_tracking_statistics();
        $data['total_users'] = $this->User_model->count_users();
        $data['total_pegawai'] = $this->User_model->count_pegawai();
        $data['total_tahap'] = count($this->Tahap_model->get_all_tahap());
        $data['total_jenis'] = $this->Jenis_model->count_jenis();

        // Get recent activities
        $data['recent_activities'] = $this->Tracking_model->get_recent_activities(10);

        // Get berkas by stage
        $tahap_list = $this->Tahap_model->get_all_tahap();
        $data['berkas_by_tahap'] = array();
        foreach ($tahap_list as $tahap) {
            $data['berkas_by_tahap'][$tahap->nama_tahap] = $this->Berkas_model->count_berkas_by_tahap($tahap->id_tahap);
        }

        $this->load->view('admin/dashboard', $data);
    }
}
