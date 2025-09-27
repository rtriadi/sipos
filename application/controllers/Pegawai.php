<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pegawai extends Pegawai_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Berkas_model');
        $this->load->model('Tracking_model');
        $this->load->model('User_model');
        $this->load->model('Tahap_model');
        $this->load->model('Jenis_model');
        $this->load->library('form_validation');

        // Set timezone to Asia/Makassar (UTC+8)
        date_default_timezone_set('Asia/Makassar');

        // Check if user is pegawai
        if ($this->session->userdata('role') !== 'pegawai') {
            show_error('Akses ditolak. Hanya pegawai yang dapat mengakses halaman ini.', 403);
        }
    }

    public function index()
    {
        $data['title'] = 'Dashboard Pegawai - SIPOS';

        $user_id = $this->session->userdata('id_user');

        // Get berkas assigned to current user
        $data['berkas_saya'] = $this->Berkas_model->get_berkas_by_user($user_id);
        $data['berkas_aktif'] = $this->Berkas_model->get_berkas_aktif_by_user($user_id);
        $data['berkas_selesai'] = $this->Berkas_model->get_berkas_selesai_by_user($user_id);

        // Get recent activities
        $data['recent_activities'] = $this->Tracking_model->get_recent_activities_by_user($user_id, 10);

        // Statistics
        $data['stats'] = array(
            'total_berkas' => count($data['berkas_saya']),
            'berkas_aktif' => count($data['berkas_aktif']),
            'berkas_selesai' => count($data['berkas_selesai']),
            'total_aktivitas' => $this->Tracking_model->count_activities_by_user($user_id)
        );

        $this->load->view('pegawai/dashboard', $data);
    }

    public function berkas()
    {
        $user_id = $this->session->userdata('id_user');

        // Get all berkas assigned to current user
        $berkas_list = $this->Berkas_model->get_berkas_by_user($user_id);

        // Add jenis and tahap info for each berkas
        foreach ($berkas_list as $berkas) {
            $berkas->jenis_info = $this->Jenis_model->get_jenis_by_id($berkas->id_jenis);
            $berkas->tahap_info = $this->Tahap_model->get_tahap_by_id($berkas->posisi_tahap_id);
        }

        // Layout configuration
        $data['title'] = 'Berkas Saya';
        $data['sidebar_data'] = [
            'brand_small' => 'Pegawai Panel',
            'gradient' => '#4facfe 0%, #00f2fe 100%',
            'menu_items' => [
                ['label' => 'Dashboard', 'url' => 'pegawai', 'icon' => 'bi-speedometer2'],
                ['label' => 'Berkas Saya', 'url' => 'pegawai/berkas', 'icon' => 'bi-folder', 'active' => true],
                ['label' => 'Cari Berkas', 'url' => 'pegawai/cari_berkas', 'icon' => 'bi-search'],
                ['label' => 'Riwayat', 'url' => 'pegawai/riwayat', 'icon' => 'bi-clock-history'],
            ],
            'user_info' => [
                'name' => $this->session->userdata('nama_lengkap'),
                'profile_url' => 'pegawai/profil'
            ]
        ];

        $data['header_data'] = [
            'title' => 'Berkas Saya',
            'icon' => 'bi-folder',
            'breadcrumb' => [
                ['label' => 'Dashboard', 'url' => 'pegawai'],
                ['label' => 'Berkas Saya']
            ],
            'actions' => [
                ['label' => 'Tambah Berkas', 'url' => 'pegawai/tambah_berkas', 'icon' => 'bi-plus-circle', 'variant' => 'success'],
                ['label' => 'Cari Berkas', 'url' => 'pegawai/cari_berkas', 'icon' => 'bi-search', 'variant' => 'outline-primary']
            ]
        ];

        // Statistics
        $stats_aktif = 0;
        $stats_selesai = 0;
        foreach ($berkas_list as $berkas) {
            if ($berkas->status_berkas === 'aktif') $stats_aktif++;
            elseif ($berkas->status_berkas === 'selesai') $stats_selesai++;
        }

        $data['content_data'] = [
            'stats' => [
                [
                    'label' => 'Total Berkas',
                    'value' => count($berkas_list),
                    'icon' => 'bi-folder-fill',
                    'color' => 'primary',
                    'col' => '4'
                ],
                [
                    'label' => 'Berkas Aktif',
                    'value' => $stats_aktif,
                    'icon' => 'bi-check-circle-fill',
                    'color' => 'success',
                    'col' => '4'
                ],
                [
                    'label' => 'Berkas Selesai',
                    'value' => $stats_selesai,
                    'icon' => 'bi-archive-fill',
                    'color' => 'info',
                    'col' => '4'
                ]
            ],
            'table_config' => [
                'title' => 'Daftar Berkas Yang Ditugaskan',
                'icon' => 'bi-table',
                'headers' => [
                    ['label' => '#'],
                    ['label' => 'Nomor Perkara'],
                    ['label' => 'Jenis Berkas'],
                    ['label' => 'Tahap Proses'],
                    ['label' => 'Status'],
                    ['label' => 'Tanggal Masuk'],
                    ['label' => 'Aksi', 'type' => 'actions']
                ],
                'data' => array_map(function ($berkas, $index) {
                    return [
                        ($index + 1),
                        $berkas->nomor_perkara,
                        $berkas->nama_jenis,
                        '<span class="badge bg-secondary">' . $berkas->nama_tahap . '</span><br><small class="text-muted">Urutan: ' . $berkas->urutan . '</small>',
                        $berkas->status_berkas,
                        date('d/m/Y', strtotime($berkas->tanggal_masuk)),
                        'id_berkas' => $berkas->id_berkas
                    ];
                }, $berkas_list, array_keys($berkas_list)),
                'actions' => [
                    ['label' => 'Detail', 'url' => 'pegawai/berkas_detail/{id}', 'icon' => 'bi-eye', 'variant' => 'outline-primary']
                ],
                'empty_message' => 'Belum ada berkas yang ditugaskan kepada Anda'
            ]
        ];

        $data['show_header'] = true;
        $data['content_view'] = 'pegawai/berkas/index_refactored';
        $this->load->view('layouts/main', $data);
    }

    public function tambah_berkas()
    {
        $data['title'] = 'Tambah Berkas Baru - SIPOS';

        // Get master data for form
        $data['jenis_list'] = $this->Jenis_model->get_all_jenis();
        $data['tahap_list'] = $this->Tahap_model->get_all_tahap();

        if ($this->input->post()) {
            $this->form_validation->set_rules('nomor_perkara', 'Nomor Perkara', 'required|is_unique[berkas_perkara.nomor_perkara]');
            $this->form_validation->set_rules('id_jenis', 'Jenis Berkas', 'required|integer');
            $this->form_validation->set_rules('tanggal_masuk', 'Tanggal Masuk', 'required|date');

            if ($this->form_validation->run()) {
                $user_id = $this->session->userdata('id_user');

                // Get the first tahap (initial stage)
                $first_tahap = $this->Tahap_model->get_tahap_by_urutan(1);

                $berkas_data = array(
                    'nomor_perkara' => $this->input->post('nomor_perkara'),
                    'id_jenis' => $this->input->post('id_jenis'),
                    'tanggal_masuk' => $this->input->post('tanggal_masuk'),
                    'posisi_user_id' => $user_id,
                    'posisi_tahap_id' => $first_tahap->id_tahap,
                    'status_berkas' => 'aktif'
                );

                if ($this->Berkas_model->create_berkas($berkas_data)) {
                    // Create initial tracking record
                    $berkas_id = $this->db->insert_id();
                    $this->Tracking_model->create_initial_tracking(
                        $berkas_id,
                        $first_tahap->id_tahap,
                        $user_id,
                        'Berkas baru dicatat oleh pegawai'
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

    public function berkas_detail($id_berkas)
    {
        $data['title'] = 'Detail Berkas - SIPOS';

        $user_id = $this->session->userdata('id_user');

        // Get berkas detail
        $data['berkas'] = $this->Berkas_model->get_berkas_by_id($id_berkas);

        if (!$data['berkas'] || $data['berkas']->posisi_user_id != $user_id) {
            show_404();
        }

        // Get related information
        $data['berkas']->jenis_info = $this->Jenis_model->get_jenis_by_id($data['berkas']->id_jenis);
        $data['berkas']->tahap_info = $this->Tahap_model->get_tahap_by_id($data['berkas']->posisi_tahap_id);
        $data['berkas']->user_info = $this->User_model->get_user_by_id($data['berkas']->posisi_user_id);

        // Get tracking history
        $data['riwayat'] = $this->Tracking_model->get_riwayat_by_berkas($id_berkas);

        // Get next tahap options (for handover)
        $current_tahap = $this->Tahap_model->get_tahap_by_id($data['berkas']->posisi_tahap_id);
        $data['next_tahap'] = $this->Tahap_model->get_tahap_by_urutan($current_tahap->urutan + 1);

        // Get available pegawai for handover (exclude current user)
        $data['pegawai_list'] = $this->User_model->get_pegawai_list();
        $data['pegawai_list'] = array_filter($data['pegawai_list'], function ($pegawai) use ($user_id) {
            return $pegawai->id_user != $user_id;
        });

        $this->load->view('pegawai/berkas/detail', $data);
    }

    public function serah_terima($id_berkas)
    {
        $user_id = $this->session->userdata('id_user');

        // Get berkas
        $berkas = $this->Berkas_model->get_berkas_by_id($id_berkas);

        if (!$berkas || $berkas->posisi_user_id != $user_id) {
            show_404();
        }

        if ($this->input->post()) {
            $this->form_validation->set_rules('id_tahap_baru', 'Tahap Baru', 'required|integer');
            $this->form_validation->set_rules('user_penerima', 'Pegawai Penerima', 'required|integer');
            $this->form_validation->set_rules('catatan', 'Catatan', 'trim|max_length[500]');

            if ($this->form_validation->run()) {
                $id_tahap_baru = $this->input->post('id_tahap_baru');
                $user_penerima = $this->input->post('user_penerima');
                $catatan = $this->input->post('catatan');

                // Start transaction
                $this->db->trans_start();

                // Update berkas position
                $this->Berkas_model->update_berkas($id_berkas, array(
                    'posisi_user_id' => $user_penerima,
                    'posisi_tahap_id' => $id_tahap_baru
                ));

                // Add tracking record
                $this->Tracking_model->add_tracking(array(
                    'id_berkas' => $id_berkas,
                    'id_tahap_proses' => $id_tahap_baru,
                    'user_bertanggung_jawab' => $user_penerima,
                    'user_penyerah' => $user_id,
                    'waktu_serah_terima' => date('Y-m-d H:i:s'),
                    'catatan' => $catatan
                ));

                // Note: Berkas in "arsip" stage remain "aktif" until manually completed via "Selesaikan Berkas"

                $this->db->trans_complete();

                if ($this->db->trans_status()) {
                    $this->session->set_flashdata('success', 'Berkas berhasil diserahkan ke pegawai penerima!');
                    redirect('pegawai/berkas');
                } else {
                    $this->session->set_flashdata('error', 'Gagal melakukan serah terima berkas!');
                    redirect('pegawai/berkas_detail/' . $id_berkas);
                }
            }
        }

        redirect('pegawai/berkas_detail/' . $id_berkas);
    }

    public function selesaikan_berkas($id_berkas)
    {
        $user_id = $this->session->userdata('id_user');

        // Get berkas
        $berkas = $this->Berkas_model->get_berkas_by_id($id_berkas);

        if (!$berkas || $berkas->posisi_user_id != $user_id || $berkas->status_berkas !== 'aktif') {
            show_404();
        }

        // Load tahap info (not included in get_berkas_by_id)
        $berkas->tahap_info = $this->Tahap_model->get_tahap_by_id($berkas->posisi_tahap_id);

        // Check if berkas is in arsip stage
        // Debug: Check tahap name
        $tahap_name = isset($berkas->tahap_info->nama_tahap) ? $berkas->tahap_info->nama_tahap : 'NOT_SET';
        $is_arsip = stripos(strtolower($tahap_name), 'arsip') !== false;

        if (!$is_arsip) {
            $this->session->set_flashdata('error', 'Berkas harus berada di tahap Arsip untuk dapat diselesaikan! (Tahap saat ini: ' . $tahap_name . ')');
            redirect('pegawai/berkas_detail/' . $id_berkas);
        }

        if ($this->input->post()) {
            $this->form_validation->set_rules('catatan_selesai', 'Catatan Penyelesaian', 'trim|max_length[500]');

            if ($this->form_validation->run()) {
                $catatan_selesai = $this->input->post('catatan_selesai');

                // Start transaction
                $this->db->trans_start();

                // Update berkas status to selesai
                $this->Berkas_model->update_berkas($id_berkas, array('status_berkas' => 'selesai'));

                // Add final tracking record
                $this->Tracking_model->add_tracking(array(
                    'id_berkas' => $id_berkas,
                    'id_tahap_proses' => $berkas->posisi_tahap_id,
                    'user_bertanggung_jawab' => $user_id,
                    'user_penyerah' => $user_id,
                    'waktu_serah_terima' => date('Y-m-d H:i:s'),
                    'catatan' => $catatan_selesai ? 'Berkas diselesaikan: ' . $catatan_selesai : 'Berkas telah diselesaikan'
                ));

                $this->db->trans_complete();

                if ($this->db->trans_status()) {
                    $this->session->set_flashdata('success', 'Berkas berhasil diselesaikan!');
                    redirect('pegawai/berkas');
                } else {
                    $this->session->set_flashdata('error', 'Gagal menyelesaikan berkas!');
                    redirect('pegawai/berkas_detail/' . $id_berkas);
                }
            }
        }

        redirect('pegawai/berkas_detail/' . $id_berkas);
    }

    public function cari_berkas()
    {
        $data['title'] = 'Cari Berkas - SIPOS';

        $keyword = $this->input->get('keyword');

        if ($keyword) {
            $user_id = $this->session->userdata('id_user');
            $data['berkas_list'] = $this->Berkas_model->search_berkas_by_user($keyword, $user_id);
            $data['keyword'] = $keyword;

            // Add jenis and tahap info
            foreach ($data['berkas_list'] as $berkas) {
                $berkas->jenis_info = $this->Jenis_model->get_jenis_by_id($berkas->id_jenis);
                $berkas->tahap_info = $this->Tahap_model->get_tahap_by_id($berkas->posisi_tahap_id);
            }
        }

        $this->load->view('pegawai/cari_berkas', $data);
    }

    public function riwayat()
    {
        $data['title'] = 'Riwayat Aktivitas - SIPOS';

        $user_id = $this->session->userdata('id_user');

        // Get all tracking activities for current user
        $data['riwayat_list'] = $this->Tracking_model->get_riwayat_by_user($user_id);

        // Add berkas info for each activity
        foreach ($data['riwayat_list'] as $riwayat) {
            $riwayat->berkas_info = $this->Berkas_model->get_berkas_by_id($riwayat->id_berkas);
            $riwayat->tahap_info = $this->Tahap_model->get_tahap_by_id($riwayat->id_tahap_proses);
            if ($riwayat->user_penyerah) {
                $riwayat->penyerah_info = $this->User_model->get_user_by_id($riwayat->user_penyerah);
            }
        }

        $this->load->view('pegawai/riwayat', $data);
    }

    public function profil()
    {
        $data['title'] = 'Profil Saya - SIPOS';

        $user_id = $this->session->userdata('id_user');
        $data['user'] = $this->User_model->get_user_by_id($user_id);

        if ($this->input->post()) {
            $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required');
            $this->form_validation->set_rules('current_password', 'Password Lama', 'required');

            if ($this->form_validation->run()) {
                $current_password = $this->input->post('current_password');
                $new_password = $this->input->post('new_password');
                $nama_lengkap = $this->input->post('nama_lengkap');

                // Verify current password
                if (password_verify($current_password, $data['user']->password)) {
                    $update_data = array('nama_lengkap' => $nama_lengkap);

                    if (!empty($new_password)) {
                        $this->form_validation->set_rules('new_password', 'Password Baru', 'min_length[6]');
                        $this->form_validation->set_rules('confirm_password', 'Konfirmasi Password', 'matches[new_password]');

                        if ($this->form_validation->run()) {
                            $update_data['password'] = password_hash($new_password, PASSWORD_DEFAULT);
                        }
                    }

                    if ($this->User_model->update_user($user_id, $update_data)) {
                        $this->session->set_flashdata('success', 'Profil berhasil diperbarui!');
                        $this->session->set_userdata('nama_lengkap', $nama_lengkap);
                        redirect('pegawai/profil');
                    } else {
                        $this->session->set_flashdata('error', 'Gagal memperbarui profil!');
                    }
                } else {
                    $this->session->set_flashdata('error', 'Password lama salah!');
                }
            }
        }

        $this->load->view('pegawai/profil', $data);
    }
}
