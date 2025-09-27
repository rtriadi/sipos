<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Jenis extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Jenis_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $jenis_list = $this->Jenis_model->get_all_jenis();

        // Add usage statistics for each jenis
        foreach ($jenis_list as $jenis) {
            $this->db->where('id_jenis', $jenis->id_jenis);
            $jenis->total_berkas = $this->db->count_all_results('berkas_perkara');

            $this->db->where('id_jenis', $jenis->id_jenis);
            $this->db->where('status_berkas', 'aktif');
            $jenis->berkas_aktif = $this->db->count_all_results('berkas_perkara');
        }

        // Layout configuration
        $data['title'] = 'Jenis Berkas';
        $data['sidebar_data'] = get_admin_sidebar_data('jenis');
        $data['header_data'] = get_admin_header_data(
            'Jenis Berkas',
            'bi-tags',
            [
                ['label' => 'Dashboard', 'url' => 'admin/dashboard'],
                ['label' => 'Jenis Berkas']
            ],
            [
                ['label' => 'Tambah Jenis', 'url' => 'admin/jenis/create', 'icon' => 'bi-plus-circle', 'variant' => 'success']
            ]
        );

        // Statistics
        $total_jenis = count($jenis_list);
        $total_berkas = array_sum(array_column($jenis_list, 'total_berkas'));
        $aktif_berkas = array_sum(array_column($jenis_list, 'berkas_aktif'));

        $data['content_data'] = [
            'stats' => [
                [
                    'label' => 'Total Jenis',
                    'value' => $total_jenis,
                    'icon' => 'bi-tags',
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
                'title' => 'Daftar Jenis Berkas',
                'icon' => 'bi-table',
                'headers' => [
                    ['label' => '#'],
                    ['label' => 'Nama Jenis'],
                    ['label' => 'Keterangan'],
                    ['label' => 'Total Berkas'],
                    ['label' => 'Berkas Aktif'],
                    ['label' => 'Aksi', 'type' => 'actions']
                ],
                'data' => array_map(function ($jenis, $index) {
                    return [
                        ($index + 1),
                        $jenis->nama_jenis,
                        isset($jenis->keterangan) ? $jenis->keterangan : '-',
                        $jenis->total_berkas,
                        $jenis->berkas_aktif,
                        'id' => $jenis->id_jenis
                    ];
                }, $jenis_list, array_keys($jenis_list)),
                'actions' => [
                    ['label' => 'Edit', 'url' => 'admin/jenis/edit/{id}', 'icon' => 'bi-pencil', 'variant' => 'outline-warning'],
                    ['label' => 'Hapus', 'url' => 'admin/jenis/delete/{id}', 'icon' => 'bi-trash', 'variant' => 'outline-danger']
                ],
                'empty_message' => 'Belum ada jenis berkas yang terdaftar'
            ]
        ];

        $data['show_header'] = true;
        $data['content_view'] = 'admin/jenis/index_refactored';
        $this->load->view('layouts/main', $data);
    }

    public function create()
    {
        $data['title'] = 'Tambah Jenis Berkas - SIPOS';

        if ($this->input->post()) {
            $this->form_validation->set_rules('nama_jenis', 'Nama Jenis', 'required|is_unique[master_jenis_berkas.nama_jenis]');
            $this->form_validation->set_rules('keterangan', 'Keterangan', 'trim|max_length[500]');

            if ($this->form_validation->run()) {
                $jenis_data = array(
                    'nama_jenis' => $this->input->post('nama_jenis'),
                    'keterangan' => $this->input->post('keterangan')
                );

                if ($this->Jenis_model->create_jenis($jenis_data)) {
                    $this->session->set_flashdata('success', 'Jenis berkas berhasil ditambahkan!');
                    redirect('admin/jenis');
                } else {
                    $this->session->set_flashdata('error', 'Gagal menambahkan jenis berkas!');
                }
            }
        }

        $this->load->view('admin/jenis/create', $data);
    }

    public function edit($id)
    {
        $data['title'] = 'Edit Jenis Berkas - SIPOS';
        $data['jenis'] = $this->Jenis_model->get_jenis_by_id($id);

        if (!$data['jenis']) {
            show_404();
        }

        if ($this->input->post()) {
            $this->form_validation->set_rules('nama_jenis', 'Nama Jenis', 'required');
            $this->form_validation->set_rules('keterangan', 'Keterangan', 'trim|max_length[500]');

            // Check if nama_jenis is unique (exclude current jenis)
            if ($this->input->post('nama_jenis') !== $data['jenis']->nama_jenis) {
                $this->form_validation->set_rules('nama_jenis', 'Nama Jenis', 'is_unique[master_jenis_berkas.nama_jenis]');
            }

            if ($this->form_validation->run()) {
                $jenis_data = array(
                    'nama_jenis' => $this->input->post('nama_jenis'),
                    'keterangan' => $this->input->post('keterangan')
                );

                if ($this->Jenis_model->update_jenis($id, $jenis_data)) {
                    $this->session->set_flashdata('success', 'Jenis berkas berhasil diperbarui!');
                    redirect('admin/jenis');
                } else {
                    $this->session->set_flashdata('error', 'Gagal memperbarui jenis berkas!');
                }
            }
        }

        $this->load->view('admin/jenis/edit', $data);
    }

    public function delete($id)
    {
        $jenis = $this->Jenis_model->get_jenis_by_id($id);
        if (!$jenis) {
            show_404();
        }

        // Check if jenis is being used in berkas_perkara
        $this->db->where('id_jenis', $id);
        $berkas_count = $this->db->count_all_results('berkas_perkara');

        if ($berkas_count > 0) {
            $this->session->set_flashdata('error', 'Jenis berkas tidak dapat dihapus karena masih digunakan oleh ' . $berkas_count . ' berkas!');
            redirect('admin/jenis');
        }

        if ($this->Jenis_model->delete_jenis($id)) {
            $this->session->set_flashdata('success', 'Jenis berkas berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus jenis berkas!');
        }

        redirect('admin/jenis');
    }
}
