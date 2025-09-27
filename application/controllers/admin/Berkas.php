<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Berkas extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Berkas_model');
        $this->load->model('User_model');
        $this->load->model('Tahap_model');
        $this->load->model('Jenis_model');
        $this->load->model('Tracking_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        // Get all berkas with related data
        $berkas_list = $this->Berkas_model->get_all_berkas();

        // Layout configuration
        $data['title'] = 'Kelola Berkas';
        $data['sidebar_data'] = get_admin_sidebar_data('berkas');
        $data['header_data'] = get_admin_header_data(
            'Kelola Berkas',
            'bi-folder',
            [
                ['label' => 'Dashboard', 'url' => 'admin/dashboard'],
                ['label' => 'Kelola Berkas']
            ],
            [
                ['label' => 'Laporan Berkas', 'url' => 'admin/laporan', 'icon' => 'bi-graph-up', 'variant' => 'outline-primary']
            ]
        );

        // Statistics
        $total_berkas = count($berkas_list);
        $aktif_berkas = 0;
        $selesai_berkas = 0;
        $ditunda_berkas = 0;

        foreach ($berkas_list as $berkas) {
            switch ($berkas->status_berkas) {
                case 'aktif':
                    $aktif_berkas++;
                    break;
                case 'selesai':
                    $selesai_berkas++;
                    break;
                case 'ditunda':
                    $ditunda_berkas++;
                    break;
            }
        }

        $data['content_data'] = [
            'stats' => [
                [
                    'label' => 'Total Berkas',
                    'value' => $total_berkas,
                    'icon' => 'bi-folder-fill',
                    'color' => 'primary',
                    'col' => '3'
                ],
                [
                    'label' => 'Berkas Aktif',
                    'value' => $aktif_berkas,
                    'icon' => 'bi-check-circle-fill',
                    'color' => 'success',
                    'col' => '3'
                ],
                [
                    'label' => 'Berkas Selesai',
                    'value' => $selesai_berkas,
                    'icon' => 'bi-archive-fill',
                    'color' => 'info',
                    'col' => '3'
                ],
                [
                    'label' => 'Berkas Ditunda',
                    'value' => $ditunda_berkas,
                    'icon' => 'bi-pause-circle-fill',
                    'color' => 'warning',
                    'col' => '3'
                ]
            ],
            'table_config' => [
                'title' => 'Daftar Semua Berkas',
                'icon' => 'bi-table',
                'headers' => [
                    ['label' => '#'],
                    ['label' => 'Nomor Perkara'],
                    ['label' => 'Jenis Berkas'],
                    ['label' => 'Tahap Proses'],
                    ['label' => 'Penanggung Jawab'],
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
                        $berkas->penanggung_jawab ?? '-',
                        $berkas->status_berkas,
                        date('d/m/Y', strtotime($berkas->tanggal_masuk)),
                        'id' => $berkas->id_berkas
                    ];
                }, $berkas_list, array_keys($berkas_list)),
                'actions' => [
                    ['label' => 'Detail', 'url' => 'admin/berkas/detail/{id}', 'icon' => 'bi-eye', 'variant' => 'outline-primary'],
                    ['label' => 'Riwayat', 'url' => 'admin/berkas/riwayat/{id}', 'icon' => 'bi-clock-history', 'variant' => 'outline-info']
                ],
                'empty_message' => 'Belum ada berkas yang terdaftar'
            ]
        ];

        $data['content_view'] = 'admin/berkas/index_refactored';
        $this->load->view('layouts/main', $data);
    }

    public function detail($id_berkas)
    {
        // Get berkas detail with all related information
        $berkas = $this->Berkas_model->get_berkas_by_id($id_berkas);

        if (!$berkas) {
            show_404();
        }

        // Get related information
        $berkas->jenis_info = $this->Jenis_model->get_jenis_by_id($berkas->id_jenis);
        $berkas->tahap_info = $this->Tahap_model->get_tahap_by_id($berkas->posisi_tahap_id);
        $berkas->user_info = $this->User_model->get_user_by_id($berkas->posisi_user_id);

        // Get tracking history
        $riwayat = $this->Tracking_model->get_riwayat_by_berkas($id_berkas);

        // Layout configuration
        $data['title'] = 'Detail Berkas: ' . $berkas->nomor_perkara;
        $data['sidebar_data'] = [
            'brand_small' => 'Admin Panel',
            'gradient' => '#667eea 0%, #764ba2 100%',
            'menu_items' => [
                ['label' => 'Dashboard', 'url' => 'admin/dashboard', 'icon' => 'bi-speedometer2'],
                ['label' => 'Kelola Pegawai', 'url' => 'admin/users', 'icon' => 'bi-people'],
                ['label' => 'Kelola Berkas', 'url' => 'admin/berkas', 'icon' => 'bi-folder'],
                ['label' => 'Tahap Proses', 'url' => 'admin/tahap', 'icon' => 'bi-list-ol'],
                ['label' => 'Jenis Berkas', 'url' => 'admin/jenis', 'icon' => 'bi-tags'],
                ['label' => 'Laporan', 'url' => 'admin/laporan', 'icon' => 'bi-graph-up'],
            ],
            'user_info' => [
                'name' => $this->session->userdata('nama_lengkap'),
                'logout_url' => 'auth/logout'
            ]
        ];

        $data['header_data'] = [
            'title' => 'Detail Berkas',
            'subtitle' => $berkas->nomor_perkara,
            'icon' => 'bi-folder',
            'breadcrumb' => [
                ['label' => 'Dashboard', 'url' => 'admin/dashboard'],
                ['label' => 'Kelola Berkas', 'url' => 'admin/berkas'],
                ['label' => 'Detail Berkas']
            ],
            'actions' => [
                ['label' => 'Kembali', 'url' => 'admin/berkas', 'icon' => 'bi-arrow-left', 'variant' => 'outline-secondary'],
                ['label' => 'Riwayat Lengkap', 'url' => 'admin/berkas/riwayat/' . $id_berkas, 'icon' => 'bi-clock-history', 'variant' => 'outline-info']
            ]
        ];

        $data['content_data'] = [
            'berkas' => $berkas,
            'riwayat' => $riwayat
        ];

        $data['content_view'] = 'admin/berkas/detail_refactored';
        $this->load->view('layouts/main', $data);
    }

    public function riwayat($id_berkas)
    {
        // Get berkas info
        $berkas = $this->Berkas_model->get_berkas_by_id($id_berkas);

        if (!$berkas) {
            show_404();
        }

        // Get tracking history
        $riwayat_list = $this->Tracking_model->get_riwayat_by_berkas($id_berkas);

        // Add additional info for each riwayat
        foreach ($riwayat_list as $riwayat) {
            $riwayat->tahap_info = $this->Tahap_model->get_tahap_by_id($riwayat->id_tahap_proses);
            $riwayat->penerima_info = $this->User_model->get_user_by_id($riwayat->user_bertanggung_jawab);
            if ($riwayat->user_penyerah) {
                $riwayat->penyerah_info = $this->User_model->get_user_by_id($riwayat->user_penyerah);
            }
        }

        // Layout configuration
        $data['title'] = 'Riwayat Berkas: ' . $berkas->nomor_perkara;
        $data['sidebar_data'] = [
            'brand_small' => 'Admin Panel',
            'gradient' => '#667eea 0%, #764ba2 100%',
            'menu_items' => [
                ['label' => 'Dashboard', 'url' => 'admin/dashboard', 'icon' => 'bi-speedometer2'],
                ['label' => 'Kelola Pegawai', 'url' => 'admin/users', 'icon' => 'bi-people'],
                ['label' => 'Kelola Berkas', 'url' => 'admin/berkas', 'icon' => 'bi-folder'],
                ['label' => 'Tahap Proses', 'url' => 'admin/tahap', 'icon' => 'bi-list-ol'],
                ['label' => 'Jenis Berkas', 'url' => 'admin/jenis', 'icon' => 'bi-tags'],
                ['label' => 'Laporan', 'url' => 'admin/laporan', 'icon' => 'bi-graph-up'],
            ],
            'user_info' => [
                'name' => $this->session->userdata('nama_lengkap'),
                'logout_url' => 'auth/logout'
            ]
        ];

        $data['header_data'] = [
            'title' => 'Riwayat Berkas',
            'subtitle' => $berkas->nomor_perkara,
            'icon' => 'bi-clock-history',
            'breadcrumb' => [
                ['label' => 'Dashboard', 'url' => 'admin/dashboard'],
                ['label' => 'Kelola Berkas', 'url' => 'admin/berkas'],
                ['label' => 'Detail Berkas', 'url' => 'admin/berkas/detail/' . $id_berkas],
                ['label' => 'Riwayat']
            ],
            'actions' => [
                ['label' => 'Kembali ke Detail', 'url' => 'admin/berkas/detail/' . $id_berkas, 'icon' => 'bi-arrow-left', 'variant' => 'outline-secondary']
            ]
        ];

        $data['content_data'] = [
            'berkas' => $berkas,
            'riwayat_list' => $riwayat_list
        ];

        $data['content_view'] = 'admin/berkas/riwayat_refactored';
        $this->load->view('layouts/main', $data);
    }
}
