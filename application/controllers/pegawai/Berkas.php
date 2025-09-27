<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Berkas extends Pegawai_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Berkas_model');
        $this->load->model('Jenis_model');
        $this->load->model('Tahap_model');
        $this->load->model('User_model');
        $this->load->model('Tracking_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data['title'] = 'Berkas Saya - SIPOS';
        $user = $this->get_user_data();
        $data['user'] = $user;

        // Get berkas assigned to current user
        $data['berkas_list'] = $this->Berkas_model->get_berkas_by_user($user['id_user']);

        $this->load->view('pegawai/berkas/index', $data);
    }

    public function tambah()
    {
        $data['title'] = 'Tambah Berkas Baru - SIPOS';
        $data['user'] = $this->get_user_data();
        $data['jenis_list'] = $this->Jenis_model->get_all_jenis();
        $data['pegawai_list'] = $this->User_model->get_pegawai_list();

        if ($this->input->post()) {
            $this->form_validation->set_rules('nomor_perkara', 'Nomor Perkara', 'required|is_unique[berkas_perkara.nomor_perkara]');
            $this->form_validation->set_rules('id_jenis', 'Jenis Berkas', 'required');
            $this->form_validation->set_rules('tanggal_masuk', 'Tanggal Masuk', 'required');
            $this->form_validation->set_rules('posisi_user_id', 'Pegawai Penanggung Jawab', 'required');

            if ($this->form_validation->run()) {
                $berkas_data = array(
                    'nomor_perkara' => $this->input->post('nomor_perkara'),
                    'id_jenis' => $this->input->post('id_jenis'),
                    'tanggal_masuk' => $this->input->post('tanggal_masuk'),
                    'posisi_user_id' => $this->input->post('posisi_user_id'),
                    'posisi_tahap_id' => 1, // Default to first stage (Pendaftaran)
                    'status_berkas' => 'aktif'
                );

                $berkas_id = $this->Berkas_model->create_berkas($berkas_data);

                if ($berkas_id) {
                    // Create initial tracking record
                    $this->Tracking_model->create_initial_tracking(
                        $berkas_id,
                        1, // First stage
                        $this->input->post('posisi_user_id'),
                        'Berkas baru dicatat dalam sistem'
                    );

                    $this->session->set_flashdata('success', 'Berkas berhasil ditambahkan!');
                    redirect('pegawai/berkas');
                } else {
                    $this->session->set_flashdata('error', 'Gagal menambahkan berkas!');
                }
            }
        }

        $this->load->view('pegawai/berkas/tambah', $data);
    }

    public function detail($id)
    {
        $data['title'] = 'Detail Berkas - SIPOS';
        $data['user'] = $this->get_user_data();

        $data['berkas'] = $this->Berkas_model->get_berkas_by_id($id);
        if (!$data['berkas']) {
            show_404();
        }

        // Check if user has access to this berkas
        if ($data['berkas']->posisi_user_id != $data['user']['id_user'] && $data['user']['role'] != 'admin') {
            show_error('Akses ditolak. Anda tidak memiliki akses ke berkas ini.', 403);
        }

        $data['riwayat'] = $this->Tracking_model->get_riwayat_by_berkas($id);
        $data['tahap_list'] = $this->Tahap_model->get_all_tahap();
        $data['pegawai_list'] = $this->User_model->get_pegawai_list();

        $this->load->view('pegawai/berkas/detail', $data);
    }

    public function serahkan($id)
    {
        $data['title'] = 'Serah Terima Berkas - SIPOS';
        $data['user'] = $this->get_user_data();

        $data['berkas'] = $this->Berkas_model->get_berkas_by_id($id);
        if (!$data['berkas']) {
            show_404();
        }

        // Check if user is the current responsible person
        if ($data['berkas']->posisi_user_id != $data['user']['id_user']) {
            show_error('Akses ditolak. Hanya pegawai yang bertanggung jawab saat ini yang dapat menyerahkan berkas.', 403);
        }

        $data['tahap_list'] = $this->Tahap_model->get_all_tahap();
        $data['pegawai_list'] = $this->User_model->get_pegawai_list();

        if ($this->input->post()) {
            $this->form_validation->set_rules('user_penerima', 'Pegawai Penerima', 'required');
            $this->form_validation->set_rules('id_tahap', 'Tahap Proses', 'required');
            $this->form_validation->set_rules('catatan', 'Catatan', 'trim|max_length[500]');

            if ($this->form_validation->run()) {
                $user_penerima = $this->input->post('user_penerima');
                $id_tahap = $this->input->post('id_tahap');
                $catatan = $this->input->post('catatan');

                // Update berkas position
                $this->Berkas_model->update_posisi_berkas($id, $user_penerima, $id_tahap);

                // Create handover tracking record
                $this->Tracking_model->create_handover_tracking(
                    $id,
                    $id_tahap,
                    $user_penerima,
                    $data['user']['id_user'],
                    $catatan
                );

                $this->session->set_flashdata('success', 'Berkas berhasil diserahkan!');
                redirect('pegawai/berkas/detail/' . $id);
            }
        }

        $this->load->view('pegawai/berkas/serahkan', $data);
    }

    public function update_status($id)
    {
        $data['user'] = $this->get_user_data();

        $berkas = $this->Berkas_model->get_berkas_by_id($id);
        if (!$berkas) {
            show_404();
        }

        // Check if user has access to this berkas
        if ($berkas->posisi_user_id != $data['user']['id_user']) {
            show_error('Akses ditolak.', 403);
        }

        $status = $this->input->post('status');
        $valid_status = array('aktif', 'selesai', 'ditunda');

        if (in_array($status, $valid_status)) {
            $this->Berkas_model->update_berkas($id, array('status_berkas' => $status));
            $this->session->set_flashdata('success', 'Status berkas berhasil diperbarui!');
        } else {
            $this->session->set_flashdata('error', 'Status tidak valid!');
        }

        redirect('pegawai/berkas/detail/' . $id);
    }
}
