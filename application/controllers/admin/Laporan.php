<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Laporan extends Admin_Controller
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
        // Get comprehensive statistics
        $berkas_stats = $this->Berkas_model->get_berkas_statistics();
        $tracking_stats = $this->Tracking_model->get_tracking_statistics();
        $user_stats = array(
            'total_users' => $this->User_model->count_users(),
            'total_pegawai' => $this->User_model->count_pegawai(),
            'total_admin' => $this->User_model->count_users() - $this->User_model->count_pegawai()
        );

        // Get berkas by status for chart
        $berkas_by_status = array(
            'aktif' => $this->Berkas_model->count_berkas_by_status('aktif'),
            'selesai' => $this->Berkas_model->count_berkas_by_status('selesai'),
            'ditunda' => $this->Berkas_model->count_berkas_by_status('ditunda')
        );

        // Get berkas by jenis for chart
        $jenis_list = $this->Jenis_model->get_all_jenis();
        $berkas_by_jenis = array();
        foreach ($jenis_list as $jenis) {
            $this->db->where('id_jenis', $jenis->id_jenis);
            $count = $this->db->count_all_results('berkas_perkara');
            if ($count > 0) {
                $berkas_by_jenis[$jenis->nama_jenis] = $count;
            }
        }

        // Get berkas by tahap for chart
        $tahap_list = $this->Tahap_model->get_all_tahap();
        $berkas_by_tahap = array();
        foreach ($tahap_list as $tahap) {
            $count = $this->Berkas_model->count_berkas_by_tahap($tahap->id_tahap);
            if ($count > 0) {
                $berkas_by_tahap[$tahap->nama_tahap] = $count;
            }
        }

        // Get recent activities
        $recent_activities = $this->Tracking_model->get_recent_activities(20);

        // Get monthly statistics (last 12 months)
        $monthly_stats = $this->get_monthly_statistics();

        // Layout configuration
        $data['title'] = 'Laporan & Statistik';
        $data['sidebar_data'] = get_admin_sidebar_data('laporan');
        $data['header_data'] = get_admin_header_data(
            'Laporan & Statistik',
            'bi-graph-up',
            [
                ['label' => 'Dashboard', 'url' => 'admin/dashboard'],
                ['label' => 'Laporan & Statistik']
            ],
            [
                ['label' => 'Export PDF', 'url' => 'admin/laporan/export_pdf', 'icon' => 'bi-file-earmark-pdf', 'variant' => 'outline-danger'],
                ['label' => 'Export Excel', 'url' => 'admin/laporan/export_excel', 'icon' => 'bi-file-earmark-excel', 'variant' => 'outline-success']
            ]
        );

        $data['content_data'] = [
            'berkas_stats' => $berkas_stats,
            'tracking_stats' => $tracking_stats,
            'user_stats' => $user_stats,
            'berkas_by_status' => $berkas_by_status,
            'berkas_by_jenis' => $berkas_by_jenis,
            'berkas_by_tahap' => $berkas_by_tahap,
            'recent_activities' => $recent_activities,
            'monthly_stats' => $monthly_stats
        ];

        $data['show_header'] = true;
        $data['content_view'] = 'admin/laporan/index_refactored';
        $this->load->view('layouts/main', $data);
    }

    public function berkas_per_tahap()
    {
        $data['title'] = 'Laporan Berkas per Tahap - SIPOS';

        $tahap_list = $this->Tahap_model->get_all_tahap();
        $data['tahap_stats'] = array();

        foreach ($tahap_list as $tahap) {
            $data['tahap_stats'][] = array(
                'nama_tahap' => $tahap->nama_tahap,
                'urutan' => $tahap->urutan,
                'total_berkas' => $this->Berkas_model->count_berkas_by_tahap($tahap->id_tahap),
                'berkas_aktif' => $this->db->where('posisi_tahap_id', $tahap->id_tahap)
                    ->where('status_berkas', 'aktif')
                    ->count_all_results('berkas_perkara'),
                'berkas_selesai' => $this->db->where('posisi_tahap_id', $tahap->id_tahap)
                    ->where('status_berkas', 'selesai')
                    ->count_all_results('berkas_perkara')
            );
        }

        $this->load->view('admin/laporan/berkas_per_tahap', $data);
    }

    public function berkas_per_jenis()
    {
        $jenis_list = $this->Jenis_model->get_all_jenis();
        $jenis_stats = array();

        foreach ($jenis_list as $jenis) {
            $jenis_stats[] = array(
                'nama_jenis' => $jenis->nama_jenis,
                'keterangan' => isset($jenis->keterangan) ? $jenis->keterangan : '',
                'total_berkas' => $this->db->where('id_jenis', $jenis->id_jenis)
                    ->count_all_results('berkas_perkara'),
                'berkas_aktif' => $this->db->where('id_jenis', $jenis->id_jenis)
                    ->where('status_berkas', 'aktif')
                    ->count_all_results('berkas_perkara'),
                'berkas_selesai' => $this->db->where('id_jenis', $jenis->id_jenis)
                    ->where('status_berkas', 'selesai')
                    ->count_all_results('berkas_perkara')
            );
        }

        // Layout configuration
        $data['title'] = 'Berkas per Jenis';
        $data['sidebar_data'] = get_admin_sidebar_data('laporan');
        $data['header_data'] = get_admin_header_data(
            'Laporan Berkas per Jenis',
            'bi-tags',
            [
                ['label' => 'Dashboard', 'url' => 'admin/dashboard'],
                ['label' => 'Laporan', 'url' => 'admin/laporan'],
                ['label' => 'Berkas per Jenis']
            ]
        );

        $data['jenis_stats'] = $jenis_stats;
        $data['content_view'] = 'admin/laporan/berkas_per_jenis_refactored';
        $this->load->view('layouts/main', $data);
    }

    public function aktivitas_user()
    {
        $pegawai_list = $this->User_model->get_pegawai_list();
        $user_activities = array();

        foreach ($pegawai_list as $pegawai) {
            // Count berkas handled by this user
            $berkas_count = $this->db->where('posisi_user_id', $pegawai->id_user)
                ->count_all_results('berkas_perkara');

            // Count tracking activities by this user
            $activity_count = $this->db->where('user_bertanggung_jawab', $pegawai->id_user)
                ->count_all_results('tracking_riwayat');

            // Get latest activity
            $latest_activity = $this->db->select('waktu_serah_terima')
                ->where('user_bertanggung_jawab', $pegawai->id_user)
                ->order_by('waktu_serah_terima', 'DESC')
                ->limit(1)
                ->get('tracking_riwayat')
                ->row();

            if ($berkas_count > 0 || $activity_count > 0) {
                $user_activities[] = array(
                    'nama_lengkap' => $pegawai->nama_lengkap,
                    'username' => $pegawai->username,
                    'total_berkas' => $berkas_count,
                    'total_aktivitas' => $activity_count,
                    'aktivitas_terakhir' => $latest_activity ? $latest_activity->waktu_serah_terima : null
                );
            }
        }

        // Sort by total activities (descending)
        usort($user_activities, function ($a, $b) {
            return $b['total_aktivitas'] <=> $a['total_aktivitas'];
        });

        // Layout configuration
        $data['title'] = 'Aktivitas User';
        $data['sidebar_data'] = get_admin_sidebar_data('laporan');
        $data['header_data'] = get_admin_header_data(
            'Laporan Aktivitas User',
            'bi-activity',
            [
                ['label' => 'Dashboard', 'url' => 'admin/dashboard'],
                ['label' => 'Laporan', 'url' => 'admin/laporan'],
                ['label' => 'Aktivitas User']
            ]
        );

        $data['user_activities'] = $user_activities;
        $data['content_view'] = 'admin/laporan/aktivitas_user_refactored';
        $this->load->view('layouts/main', $data);
    }

    public function timeline_berkas()
    {
        // Get all berkas with their complete tracking history
        $berkas_list = $this->Berkas_model->get_all_berkas();
        $timeline_data = array();

        foreach ($berkas_list as $berkas) {
            $riwayat = $this->Tracking_model->get_riwayat_by_berkas($berkas->id_berkas);

            if (!empty($riwayat)) {
                $timeline_data[] = array(
                    'berkas' => $berkas,
                    'riwayat' => $riwayat,
                    'total_perpindahan' => count($riwayat),
                    'durasi_proses' => $this->calculate_process_duration($riwayat)
                );
            }
        }

        // Sort by most recent activity
        usort($timeline_data, function ($a, $b) {
            $a_latest = end($a['riwayat']);
            $b_latest = end($b['riwayat']);
            return strtotime($b_latest->waktu_serah_terima) <=> strtotime($a_latest->waktu_serah_terima);
        });

        // Layout configuration
        $data['title'] = 'Timeline Berkas';
        $data['sidebar_data'] = get_admin_sidebar_data('laporan');
        $data['header_data'] = get_admin_header_data(
            'Timeline Perpindahan Berkas',
            'bi-timeline',
            [
                ['label' => 'Dashboard', 'url' => 'admin/dashboard'],
                ['label' => 'Laporan', 'url' => 'admin/laporan'],
                ['label' => 'Timeline Berkas']
            ]
        );

        $data['timeline_data'] = $timeline_data;
        $data['content_view'] = 'admin/laporan/timeline_berkas_refactored';
        $this->load->view('layouts/main', $data);
    }

    public function export_pdf($type = 'dashboard')
    {
        // For now, we'll create a simple HTML-based PDF
        // In production, you would use TCPDF, mPDF, or similar library

        $data['title'] = 'Laporan SIPOS - ' . ucfirst($type);
        $data['report_type'] = $type;
        $data['generated_date'] = date('d F Y H:i:s');
        $data['generated_by'] = $this->session->userdata('nama_lengkap');

        // Get data based on type
        switch ($type) {
            case 'berkas_per_tahap':
                $data['report_data'] = $this->get_berkas_per_tahap_data();
                break;
            case 'berkas_per_jenis':
                $data['report_data'] = $this->get_berkas_per_jenis_data();
                break;
            case 'aktivitas_user':
                $data['report_data'] = $this->get_aktivitas_user_data();
                break;
            default:
                $data['report_data'] = $this->get_dashboard_data();
        }

        // Set headers for HTML download (browsers can print to PDF)
        header('Content-Type: text/html; charset=utf-8');
        header('Content-Disposition: attachment; filename="laporan_sipos_' . $type . '_' . date('Y-m-d_H-i-s') . '.html"');

        // Load and output the HTML view (can be printed to PDF)
        $this->load->view('admin/laporan/export_pdf', $data);
        exit;
    }

    public function export_excel($type = 'dashboard')
    {
        $filename = 'laporan_sipos_' . $type . '_' . date('Y-m-d_H-i-s') . '.csv';

        // Set headers for CSV download
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        // Create output stream
        $output = fopen('php://output', 'w');

        // Add BOM for proper Excel encoding
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

        // Get data and output based on type
        switch ($type) {
            case 'berkas_per_tahap':
                $this->export_csv_berkas_per_tahap($output);
                break;
            case 'berkas_per_jenis':
                $this->export_csv_berkas_per_jenis($output);
                break;
            case 'aktivitas_user':
                $this->export_csv_aktivitas_user($output);
                break;
            default:
                $this->export_csv_dashboard($output);
        }

        fclose($output);
        exit;
    }

    private function get_monthly_statistics()
    {
        $monthly_stats = array();

        for ($i = 11; $i >= 0; $i--) {
            $date = date('Y-m', strtotime("-$i months"));
            $start_date = date('Y-m-01', strtotime($date));
            $end_date = date('Y-m-t', strtotime($date));

            $berkas_count = $this->db->where('tanggal_masuk >=', $start_date)
                ->where('tanggal_masuk <=', $end_date)
                ->count_all_results('berkas_perkara');

            $activity_count = $this->db->where('waktu_serah_terima >=', $start_date . ' 00:00:00')
                ->where('waktu_serah_terima <=', $end_date . ' 23:59:59')
                ->count_all_results('tracking_riwayat');

            $monthly_stats[] = array(
                'month' => date('M Y', strtotime($date)),
                'berkas_baru' => $berkas_count,
                'aktivitas' => $activity_count
            );
        }

        return $monthly_stats;
    }

    private function calculate_process_duration($riwayat)
    {
        if (count($riwayat) < 2) {
            return null;
        }

        $first_activity = reset($riwayat);
        $last_activity = end($riwayat);

        $start_time = strtotime($first_activity->waktu_serah_terima);
        $end_time = strtotime($last_activity->waktu_serah_terima);

        $duration_seconds = $end_time - $start_time;
        $duration_days = floor($duration_seconds / 86400);

        return $duration_days;
    }

    // Helper methods for export functionality
    private function get_dashboard_data()
    {
        return array(
            'total_berkas' => $this->Berkas_model->get_berkas_statistics()['total'] ?? 0,
            'aktif' => $this->Berkas_model->count_berkas_by_status('aktif'),
            'total_users' => $this->User_model->count_users(),
            'total_pegawai' => $this->User_model->count_pegawai()
        );
    }

    private function get_berkas_per_tahap_data()
    {
        $tahap_list = $this->Tahap_model->get_all_tahap();
        $data = array();

        foreach ($tahap_list as $tahap) {
            $data[] = array(
                'nama_tahap' => $tahap->nama_tahap,
                'urutan' => $tahap->urutan,
                'total_berkas' => $this->Berkas_model->count_berkas_by_tahap($tahap->id_tahap),
                'berkas_aktif' => $this->db->where('posisi_tahap_id', $tahap->id_tahap)
                    ->where('status_berkas', 'aktif')
                    ->count_all_results('berkas_perkara'),
                'berkas_selesai' => $this->db->where('posisi_tahap_id', $tahap->id_tahap)
                    ->where('status_berkas', 'selesai')
                    ->count_all_results('berkas_perkara')
            );
        }

        return $data;
    }

    private function get_berkas_per_jenis_data()
    {
        $jenis_list = $this->Jenis_model->get_all_jenis();
        $data = array();

        foreach ($jenis_list as $jenis) {
            $data[] = array(
                'nama_jenis' => $jenis->nama_jenis,
                'keterangan' => isset($jenis->keterangan) ? $jenis->keterangan : '',
                'total_berkas' => $this->db->where('id_jenis', $jenis->id_jenis)
                    ->count_all_results('berkas_perkara'),
                'berkas_aktif' => $this->db->where('id_jenis', $jenis->id_jenis)
                    ->where('status_berkas', 'aktif')
                    ->count_all_results('berkas_perkara'),
                'berkas_selesai' => $this->db->where('id_jenis', $jenis->id_jenis)
                    ->where('status_berkas', 'selesai')
                    ->count_all_results('berkas_perkara')
            );
        }

        return $data;
    }

    private function get_aktivitas_user_data()
    {
        $pegawai_list = $this->User_model->get_pegawai_list();
        $data = array();

        foreach ($pegawai_list as $pegawai) {
            // Count berkas handled by this user
            $berkas_count = $this->db->where('posisi_user_id', $pegawai->id_user)
                ->count_all_results('berkas_perkara');

            // Count tracking activities by this user
            $activity_count = $this->db->where('user_bertanggung_jawab', $pegawai->id_user)
                ->count_all_results('tracking_riwayat');

            // Get latest activity
            $latest_activity = $this->db->select('waktu_serah_terima')
                ->where('user_bertanggung_jawab', $pegawai->id_user)
                ->order_by('waktu_serah_terima', 'DESC')
                ->limit(1)
                ->get('tracking_riwayat')
                ->row();

            if ($berkas_count > 0 || $activity_count > 0) {
                $data[] = array(
                    'nama_lengkap' => $pegawai->nama_lengkap,
                    'username' => $pegawai->username,
                    'total_berkas' => $berkas_count,
                    'total_aktivitas' => $activity_count,
                    'aktivitas_terakhir' => $latest_activity ? $latest_activity->waktu_serah_terima : null
                );
            }
        }

        // Sort by total activities (descending)
        usort($data, function ($a, $b) {
            return $b['total_aktivitas'] <=> $a['total_aktivitas'];
        });

        return $data;
    }

    private function export_csv_dashboard($output)
    {
        // Write header info
        fputcsv($output, ['SIPOS - Dashboard Summary']);
        fputcsv($output, ['Generated:', date('d F Y H:i:s')]);
        fputcsv($output, ['Generated by:', $this->session->userdata('nama_lengkap')]);
        fputcsv($output, []); // Empty row

        // Write data headers
        fputcsv($output, ['Metric', 'Value']);

        // Get data and write rows
        $data = $this->get_dashboard_data();
        fputcsv($output, ['Total Berkas', $data['total_berkas']]);
        fputcsv($output, ['Berkas Aktif', $data['aktif']]);
        fputcsv($output, ['Total User', $data['total_users']]);
        fputcsv($output, ['Total Pegawai', $data['total_pegawai']]);
    }

    private function export_csv_berkas_per_tahap($output)
    {
        // Write header info
        fputcsv($output, ['SIPOS - Laporan Berkas per Tahap']);
        fputcsv($output, ['Generated:', date('d F Y H:i:s')]);
        fputcsv($output, ['Generated by:', $this->session->userdata('nama_lengkap')]);
        fputcsv($output, []); // Empty row

        // Write data headers
        fputcsv($output, ['No', 'Nama Tahap', 'Urutan', 'Total Berkas', 'Berkas Aktif', 'Berkas Selesai']);

        // Get data and write rows
        $data = $this->get_berkas_per_tahap_data();
        $no = 1;
        foreach ($data as $item) {
            fputcsv($output, [
                $no++,
                $item['nama_tahap'],
                $item['urutan'],
                $item['total_berkas'],
                $item['berkas_aktif'],
                $item['berkas_selesai']
            ]);
        }
    }

    private function export_csv_berkas_per_jenis($output)
    {
        // Write header info
        fputcsv($output, ['SIPOS - Laporan Berkas per Jenis']);
        fputcsv($output, ['Generated:', date('d F Y H:i:s')]);
        fputcsv($output, ['Generated by:', $this->session->userdata('nama_lengkap')]);
        fputcsv($output, []); // Empty row

        // Write data headers
        fputcsv($output, ['No', 'Nama Jenis', 'Keterangan', 'Total Berkas', 'Berkas Aktif', 'Berkas Selesai']);

        // Get data and write rows
        $data = $this->get_berkas_per_jenis_data();
        $no = 1;
        foreach ($data as $item) {
            fputcsv($output, [
                $no++,
                $item['nama_jenis'],
                $item['keterangan'] ?? '-',
                $item['total_berkas'],
                $item['berkas_aktif'],
                $item['berkas_selesai']
            ]);
        }
    }

    private function export_csv_aktivitas_user($output)
    {
        // Write header info
        fputcsv($output, ['SIPOS - Laporan Aktivitas User']);
        fputcsv($output, ['Generated:', date('d F Y H:i:s')]);
        fputcsv($output, ['Generated by:', $this->session->userdata('nama_lengkap')]);
        fputcsv($output, []); // Empty row

        // Write data headers
        fputcsv($output, ['No', 'Nama Lengkap', 'Username', 'Total Berkas', 'Total Aktivitas', 'Aktivitas Terakhir']);

        // Get data and write rows
        $data = $this->get_aktivitas_user_data();
        $no = 1;
        foreach ($data as $item) {
            fputcsv($output, [
                $no++,
                $item['nama_lengkap'],
                $item['username'],
                $item['total_berkas'],
                $item['total_aktivitas'],
                $item['aktivitas_terakhir'] ? date('d/m/Y H:i', strtotime($item['aktivitas_terakhir'])) : '-'
            ]);
        }
    }
}
