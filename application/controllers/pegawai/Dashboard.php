<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends Pegawai_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Berkas_model');
        $this->load->model('Tracking_model');
        $this->load->model('Tahap_model');
        $this->load->model('Jenis_model');
    }

    public function index()
    {
        $data['title'] = 'Dashboard Pegawai - SIPOS';
        $user = $this->get_user_data();
        $data['user'] = $user;

        // Get berkas assigned to current user
        $data['my_berkas'] = $this->Berkas_model->get_berkas_by_user($user['id_user']);

        // Get recent activities for current user
        $this->db->select('tr.*, bp.nomor_perkara, mtp.nama_tahap, u1.nama_lengkap as nama_penerima, u2.nama_lengkap as nama_penyerah');
        $this->db->from('tracking_riwayat tr');
        $this->db->join('berkas_perkara bp', 'tr.id_berkas = bp.id_berkas');
        $this->db->join('master_tahap_proses mtp', 'tr.id_tahap_proses = mtp.id_tahap');
        $this->db->join('users u1', 'tr.user_bertanggung_jawab = u1.id_user');
        $this->db->join('users u2', 'tr.user_penyerah = u2.id_user', 'left');
        $this->db->where('tr.user_bertanggung_jawab', $user['id_user']);
        $this->db->order_by('tr.waktu_serah_terima', 'DESC');
        $this->db->limit(10);
        $data['recent_activities'] = $this->db->get()->result();

        // Get statistics for current user
        $data['stats'] = array(
            'total_berkas' => count($data['my_berkas']),
            'berkas_aktif' => count(array_filter($data['my_berkas'], function ($berkas) {
                return $berkas->status_berkas === 'aktif';
            }))
        );

        $this->load->view('pegawai/dashboard', $data);
    }
}
