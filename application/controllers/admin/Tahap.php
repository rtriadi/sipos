<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Tahap extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('url');
        $this->load->model('Tahap_model');
        $this->load->library('form_validation');
        $this->load->helper('admin_menu');
    }

    public function index()
    {
        $tahap_list = $this->Tahap_model->get_all_tahap();

        // Add usage statistics for each tahap
        foreach ($tahap_list as $tahap) {
            $this->db->where('posisi_tahap_id', $tahap->id_tahap);
            $tahap->total_berkas = $this->db->count_all_results('berkas_perkara');

            $this->db->where('posisi_tahap_id', $tahap->id_tahap);
            $this->db->where('status_berkas', 'aktif');
            $tahap->berkas_aktif = $this->db->count_all_results('berkas_perkara');
        }

        // Layout configuration
        $data['title'] = 'Tahap Proses';
        $data['sidebar_data'] = get_admin_sidebar_data('tahap');
        $data['header_data'] = get_admin_header_data(
            'Tahap Proses',
            'bi-list-ol',
            [
                ['label' => 'Dashboard', 'url' => 'admin/dashboard'],
                ['label' => 'Tahap Proses']
            ],
            [
                ['label' => 'Tambah Tahap', 'url' => 'admin/tahap/create', 'icon' => 'bi-plus-circle', 'variant' => 'success']
            ]
        );

        // Statistics
        $total_tahap = count($tahap_list);
        $total_berkas = array_sum(array_column($tahap_list, 'total_berkas'));
        $aktif_berkas = array_sum(array_column($tahap_list, 'berkas_aktif'));

        $data['content_data'] = [
            'stats' => [
                [
                    'label' => 'Total Tahap',
                    'value' => $total_tahap,
                    'icon' => 'bi-list-ol',
                    'color' => 'primary',
                    'col' => '3'
                ],
                [
                    'label' => 'Total Berkas',
                    'value' => $total_berkas,
                    'icon' => 'bi-folder',
                    'color' => 'info',
                    'col' => '3'
                ],
                [
                    'label' => 'Berkas Aktif',
                    'value' => $aktif_berkas,
                    'icon' => 'bi-check-circle',
                    'color' => 'success',
                    'col' => '3'
                ],
                [
                    'label' => 'Berkas Selesai',
                    'value' => $total_berkas - $aktif_berkas,
                    'icon' => 'bi-archive',
                    'color' => 'secondary',
                    'col' => '3'
                ]
            ],
            'table_config' => [
                'title' => 'Daftar Tahap Proses',
                'icon' => 'bi-table',
                'headers' => [
                    ['label' => '#'],
                    ['label' => 'Nama Tahap'],
                    ['label' => 'Urutan'],
                    ['label' => 'Total Berkas'],
                    ['label' => 'Berkas Aktif'],
                    ['label' => 'Aksi', 'type' => 'actions']
                ],
                'data' => array_map(function ($tahap, $index) {
                    return [
                        'no' => ($index + 1),
                        'nama_tahap' => $tahap->nama_tahap,
                        'urutan' => $tahap->urutan,
                        'total_berkas' => $tahap->total_berkas,
                        'berkas_aktif' => $tahap->berkas_aktif,
                        'id' => $tahap->id_tahap
                    ];
                }, $tahap_list, array_keys($tahap_list)),
                'actions' => [
                    ['label' => 'Edit', 'url' => 'admin/tahap/edit/{id}', 'icon' => 'bi-pencil', 'variant' => 'outline-warning'],
                    ['label' => 'Hapus', 'url' => 'admin/tahap/delete/{id}', 'icon' => 'bi-trash', 'variant' => 'outline-danger']
                ],
                'empty_message' => 'Belum ada tahap proses yang terdaftar'
            ],
            'tahap_list' => $tahap_list // For drag & drop functionality
        ];

        $data['show_header'] = true;
        $data['content_view'] = 'admin/tahap/index_refactored';
        $this->load->view('layouts/main', $data);
    }

    public function create()
    {
        $data['title'] = 'Tambah Tahap Proses - SIPOS';

        if ($this->input->post()) {
            $this->form_validation->set_rules('nama_tahap', 'Nama Tahap', 'required|is_unique[master_tahap_proses.nama_tahap]');
            $this->form_validation->set_rules('urutan', 'Urutan', 'required|integer|is_unique[master_tahap_proses.urutan]|greater_than[0]');

            if ($this->form_validation->run()) {
                $tahap_data = array(
                    'nama_tahap' => $this->input->post('nama_tahap'),
                    'urutan' => $this->input->post('urutan')
                );

                if ($this->Tahap_model->create_tahap($tahap_data)) {
                    $this->session->set_flashdata('success', 'Tahap proses berhasil ditambahkan!');
                    redirect('admin/tahap');
                } else {
                    $this->session->set_flashdata('error', 'Gagal menambahkan tahap proses!');
                }
            }
        }

        $this->load->view('admin/tahap/create', $data);
    }

    public function edit($id)
    {
        $data['title'] = 'Edit Tahap Proses - SIPOS';
        $data['tahap'] = $this->Tahap_model->get_tahap_by_id($id);

        if (!$data['tahap']) {
            show_404();
        }

        if ($this->input->post()) {
            $this->form_validation->set_rules('nama_tahap', 'Nama Tahap', 'required');
            $this->form_validation->set_rules('urutan', 'Urutan', 'required|integer|greater_than[0]');

            // Check if nama_tahap is unique (exclude current tahap)
            if ($this->input->post('nama_tahap') !== $data['tahap']->nama_tahap) {
                $this->form_validation->set_rules('nama_tahap', 'Nama Tahap', 'is_unique[master_tahap_proses.nama_tahap]');
            }

            // Check if urutan is unique (exclude current tahap)
            if ($this->input->post('urutan') != $data['tahap']->urutan) {
                $this->form_validation->set_rules('urutan', 'Urutan', 'is_unique[master_tahap_proses.urutan]');
            }

            if ($this->form_validation->run()) {
                $tahap_data = array(
                    'nama_tahap' => $this->input->post('nama_tahap'),
                    'urutan' => $this->input->post('urutan')
                );

                if ($this->Tahap_model->update_tahap($id, $tahap_data)) {
                    $this->session->set_flashdata('success', 'Tahap proses berhasil diperbarui!');
                    redirect('admin/tahap');
                } else {
                    $this->session->set_flashdata('error', 'Gagal memperbarui tahap proses!');
                }
            }
        }

        $this->load->view('admin/tahap/edit', $data);
    }

    public function delete($id)
    {
        $tahap = $this->Tahap_model->get_tahap_by_id($id);
        if (!$tahap) {
            show_404();
        }

        // Check if tahap is being used in berkas_perkara
        $this->db->where('posisi_tahap_id', $id);
        $berkas_count = $this->db->count_all_results('berkas_perkara');

        if ($berkas_count > 0) {
            $this->session->set_flashdata('error', 'Tahap tidak dapat dihapus karena masih digunakan oleh ' . $berkas_count . ' berkas!');
            redirect('admin/tahap');
        }

        if ($this->Tahap_model->delete_tahap($id)) {
            $this->session->set_flashdata('success', 'Tahap proses berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus tahap proses!');
        }

        redirect('admin/tahap');
    }

    public function reorder()
    {
        // Set proper JSON header
        header('Content-Type: application/json');

        if (!$this->input->post()) {
            echo json_encode(array('status' => 'error', 'message' => 'Method POST diharapkan!'));
            return;
        }

        $tahap_order = $this->input->post('tahap_order');

        if (!is_array($tahap_order) || empty($tahap_order)) {
            echo json_encode(array('status' => 'error', 'message' => 'Data urutan tidak valid atau kosong!'));
            return;
        }

        // Start transaction to ensure data integrity
        $this->db->trans_start();

        try {
            // First, temporarily set all urutan to negative values to avoid unique constraint conflicts
            $this->db->set('urutan', 'urutan * -1', FALSE);
            $this->db->update('master_tahap_proses');

            // Now update with correct order
            $success_count = 0;
            foreach ($tahap_order as $urutan => $id_tahap) {
                $new_urutan = (int)$urutan + 1;
                $this->db->where('id_tahap', $id_tahap);
                $result = $this->db->update('master_tahap_proses', array('urutan' => $new_urutan));

                if ($result) {
                    $success_count++;
                }
            }

            // Complete transaction
            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                echo json_encode(array(
                    'status' => 'error',
                    'message' => 'Gagal memperbarui urutan tahap: Transaction failed'
                ));
            } else {
                echo json_encode(array(
                    'status' => 'success',
                    'message' => "Urutan $success_count tahap berhasil diperbarui!",
                    'updated' => $success_count
                ));
            }
        } catch (Exception $e) {
            $this->db->trans_rollback();
            echo json_encode(array(
                'status' => 'error',
                'message' => 'Error: ' . $e->getMessage()
            ));
        }
    }
}
