<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Users Controller
 * Handles user management operations
 * Follows SOLID principles with single responsibility
 */
class Users extends Admin_Controller
{
    private $user_model;
    private $per_page = 10;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('form_validation');
        $this->load->library('pagination');

        $this->user_model = $this->User_model;
    }

    /**
     * Display users list with pagination
     */
    public function index()
    {
        $page = (int) $this->uri->segment(4, 0);
        $total_users = $this->user_model->count_users();

        // Configure pagination
        $this->configure_pagination($total_users, $page);

        // Get paginated users
        $users = $this->user_model->paginate($this->per_page, $page, [], 'id_user', 'DESC');

        // Prepare view data
        $data = $this->prepare_index_data($users, $total_users);
        $data['content_view'] = 'admin/users/index_refactored';
        $data['show_header'] = true;

        $this->load_view('layouts/main', $data);
    }

    /**
     * Configure pagination settings
     */
    private function configure_pagination($total_rows, $page)
    {
        $config = [
            'base_url' => site_url('admin/users/index'),
            'total_rows' => $total_rows,
            'per_page' => $this->per_page,
            'uri_segment' => 4,
            'full_tag_open' => '<nav><ul class="pagination justify-content-center">',
            'full_tag_close' => '</ul></nav>',
            'first_link' => 'First',
            'first_tag_open' => '<li class="page-item">',
            'first_tag_close' => '</li>',
            'last_link' => 'Last',
            'last_tag_open' => '<li class="page-item">',
            'last_tag_close' => '</li>',
            'next_link' => '&raquo;',
            'next_tag_open' => '<li class="page-item">',
            'next_tag_close' => '</li>',
            'prev_link' => '&laquo;',
            'prev_tag_open' => '<li class="page-item">',
            'prev_tag_close' => '</li>',
            'cur_tag_open' => '<li class="page-item active"><span class="page-link">',
            'cur_tag_close' => '</span></li>',
            'num_tag_open' => '<li class="page-item">',
            'num_tag_close' => '</li>',
            'attributes' => ['class' => 'page-link']
        ];

        $this->pagination->initialize($config);
    }

    /**
     * Prepare data for index view
     */
    private function prepare_index_data($users, $total_users)
    {
        $total_pegawai = $this->user_model->count_pegawai();
        $total_admin = $total_users - $total_pegawai;

        return [
            'title' => 'Kelola Pegawai',
            'sidebar_data' => get_admin_sidebar_data('users'),
            'header_data' => get_admin_header_data(
                'Kelola Pegawai',
                'bi-people',
                [
                    ['label' => 'Dashboard', 'url' => 'admin/dashboard'],
                    ['label' => 'Kelola Pegawai']
                ],
                [
                    ['label' => 'Tambah Pegawai', 'url' => 'admin/users/create', 'icon' => 'bi-plus-circle', 'variant' => 'success'],
                    ['label' => 'Import Excel', 'url' => 'admin/users/import', 'icon' => 'bi-file-earmark-excel', 'variant' => 'outline-primary']
                ]
            ),
            'content_data' => [
                'stats' => $this->get_user_statistics($total_users, $total_pegawai, $total_admin),
                'table_config' => $this->get_users_table_config($users),
                'pagination' => $this->pagination->create_links()
            ]
        ];
    }

    /**
     * Get user statistics for dashboard
     */
    private function get_user_statistics($total_users, $total_pegawai, $total_admin)
    {
        return [
            [
                'label' => 'Total User',
                'value' => $total_users,
                'icon' => 'bi-people-fill',
                'color' => 'primary',
                'col' => '4'
            ],
            [
                'label' => 'Pegawai',
                'value' => $total_pegawai,
                'icon' => 'bi-person-badge',
                'color' => 'success',
                'col' => '4'
            ],
            [
                'label' => 'Admin',
                'value' => $total_admin,
                'icon' => 'bi-shield-check',
                'color' => 'warning',
                'col' => '4'
            ]
        ];
    }

    /**
     * Get table configuration for users
     */
    private function get_users_table_config($users)
    {
        return [
            'title' => 'Daftar User',
            'icon' => 'bi-table',
            'headers' => [
                ['label' => '#'],
                ['label' => 'Username'],
                ['label' => 'Nama Lengkap'],
                ['label' => 'Role'],
                ['label' => 'Aksi', 'type' => 'actions']
            ],
            'data' => array_map(function ($user, $index) {
                return [
                    'no' => $index + 1,
                    'username' => $user->username,
                    'nama_lengkap' => $user->nama_lengkap,
                    'role' => '<span class="badge bg-' . ($user->role === 'admin' ? 'warning' : 'info') . '">' . ucfirst($user->role) . '</span>',
                    'id' => $user->id_user
                ];
            }, $users, array_keys($users)),
            'actions' => [
                ['label' => 'Edit', 'url' => 'admin/users/edit/{id}', 'icon' => 'bi-pencil', 'variant' => 'outline-warning'],
                ['label' => 'Password', 'url' => 'admin/users/change_password/{id}', 'icon' => 'bi-key', 'variant' => 'outline-info'],
                ['label' => 'Hapus', 'url' => 'admin/users/delete/{id}', 'icon' => 'bi-trash', 'variant' => 'outline-danger']
            ],
            'empty_message' => 'Belum ada user yang terdaftar'
        ];
    }

    public function create()
    {
        $data['title'] = 'Tambah User Baru - SIPOS';

        if ($this->input->post()) {
            $this->form_validation->set_rules('username', 'Username', 'required|is_unique[users.username]');
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
            $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required');
            $this->form_validation->set_rules('role', 'Role', 'required|in_list[admin,pegawai]');

            if ($this->form_validation->run()) {
                $user_data = array(
                    'username' => $this->input->post('username'),
                    'password' => $this->input->post('password'),
                    'nama_lengkap' => $this->input->post('nama_lengkap'),
                    'role' => $this->input->post('role')
                );

                if ($this->User_model->create_user($user_data)) {
                    $this->session->set_flashdata('success', 'User berhasil ditambahkan!');
                    redirect('admin/users');
                } else {
                    $this->session->set_flashdata('error', 'Gagal menambahkan user!');
                }
            }
        }

        $this->load->view('admin/users/create', $data);
    }

    public function edit($id)
    {
        $data['title'] = 'Edit User - SIPOS';
        $data['user'] = $this->User_model->get_user_by_id($id);

        if (!$data['user']) {
            show_404();
        }

        if ($this->input->post()) {
            $this->form_validation->set_rules('username', 'Username', 'required');
            $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required');
            $this->form_validation->set_rules('role', 'Role', 'required|in_list[admin,pegawai]');

            // Check if username is unique (exclude current user)
            if ($this->input->post('username') !== $data['user']->username) {
                $this->form_validation->set_rules('username', 'Username', 'is_unique[users.username]');
            }

            if ($this->form_validation->run()) {
                $user_data = array(
                    'username' => $this->input->post('username'),
                    'nama_lengkap' => $this->input->post('nama_lengkap'),
                    'role' => $this->input->post('role')
                );

                // Add password if provided
                if (!empty($this->input->post('password'))) {
                    $this->form_validation->set_rules('password', 'Password', 'min_length[6]');
                    if ($this->form_validation->run()) {
                        $user_data['password'] = $this->input->post('password');
                    }
                }

                if ($this->User_model->update_user($id, $user_data)) {
                    $this->session->set_flashdata('success', 'User berhasil diperbarui!');
                    redirect('admin/users');
                } else {
                    $this->session->set_flashdata('error', 'Gagal memperbarui user!');
                }
            }
        }

        $this->load->view('admin/users/edit', $data);
    }

    public function delete($id)
    {
        $user = $this->User_model->get_user_by_id($id);
        if (!$user) {
            show_404();
        }

        // Prevent deleting the current admin user
        if ($user->id_user == $this->session->userdata('id_user')) {
            $this->session->set_flashdata('error', 'Tidak dapat menghapus user yang sedang login!');
            redirect('admin/users');
        }

        if ($this->User_model->delete_user($id)) {
            $this->session->set_flashdata('success', 'User berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus user!');
        }

        redirect('admin/users');
    }

    public function change_password($id)
    {
        $data['title'] = 'Ubah Password - SIPOS';
        $data['user'] = $this->User_model->get_user_by_id($id);

        if (!$data['user']) {
            show_404();
        }

        if ($this->input->post()) {
            $this->form_validation->set_rules('password', 'Password Baru', 'required|min_length[6]');
            $this->form_validation->set_rules('confirm_password', 'Konfirmasi Password', 'required|matches[password]');

            if ($this->form_validation->run()) {
                $user_data = array('password' => $this->input->post('password'));

                if ($this->User_model->update_user($id, $user_data)) {
                    $this->session->set_flashdata('success', 'Password berhasil diubah!');
                    redirect('admin/users');
                } else {
                    $this->session->set_flashdata('error', 'Gagal mengubah password!');
                }
            }
        }

        $this->load->view('admin/users/change_password', $data);
    }

    /**
     * Import users from Excel file
     */
    public function import()
    {
        $data['title'] = 'Import Pegawai dari Excel - SIPOS';

        if ($this->input->post()) {
            $config['upload_path'] = './uploads/';
            $config['allowed_types'] = 'xlsx|xls|csv';
            $config['max_size'] = 2048; // 2MB
            $config['file_name'] = 'import_users_' . time();

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('excel_file')) {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('admin/users/import');
            } else {
                $file_data = $this->upload->data();
                $file_path = $file_data['full_path'];

                // Load PHPExcel library (if available) or use simple CSV parsing
                $this->load->library('excel');
                if (class_exists('PHPExcel_IOFactory')) {
                    try {
                        $objPHPExcel = PHPExcel_IOFactory::load($file_path);
                        $worksheet = $objPHPExcel->getActiveSheet();
                        $highestRow = $worksheet->getHighestRow();
                        $highestColumn = $worksheet->getHighestColumn();

                        $imported = 0;
                        $errors = [];

                        // Skip header row (assuming row 1 is header)
                        for ($row = 2; $row <= $highestRow; $row++) {
                            $username = trim($worksheet->getCell('A' . $row)->getValue());
                            $nama_lengkap = trim($worksheet->getCell('B' . $row)->getValue());
                            $role = trim($worksheet->getCell('C' . $row)->getValue());

                            // Validate data
                            if (empty($username) || empty($nama_lengkap)) {
                                $errors[] = "Baris $row: Username dan nama lengkap harus diisi";
                                continue;
                            }

                            // Set default role if not specified
                            if (empty($role)) {
                                $role = 'pegawai';
                            } elseif (!in_array($role, ['admin', 'pegawai'])) {
                                $errors[] = "Baris $row: Role harus 'admin' atau 'pegawai'";
                                continue;
                            }

                            // Check if username already exists
                            if ($this->User_model->get_user_by_username($username)) {
                                $errors[] = "Baris $row: Username '$username' sudah ada";
                                continue;
                            }

                            // Create user with default password
                            $user_data = [
                                'username' => $username,
                                'password' => 'password123', // Default password
                                'nama_lengkap' => $nama_lengkap,
                                'role' => $role
                            ];

                            if ($this->User_model->create_user($user_data)) {
                                $imported++;
                            } else {
                                $errors[] = "Baris $row: Gagal menyimpan user '$username'";
                            }
                        }

                        // Clean up uploaded file
                        unlink($file_path);

                        if ($imported > 0) {
                            $message = "$imported user berhasil diimport!";
                            if (!empty($errors)) {
                                $message .= " Namun ada " . count($errors) . " error: " . implode('; ', array_slice($errors, 0, 3));
                                if (count($errors) > 3) {
                                    $message .= " dan " . (count($errors) - 3) . " error lainnya.";
                                }
                            }
                            $this->session->set_flashdata('success', $message);
                        } else {
                            $this->session->set_flashdata('error', 'Tidak ada data yang berhasil diimport. Errors: ' . implode('; ', $errors));
                        }
                    } catch (Exception $e) {
                        $this->session->set_flashdata('error', 'Error membaca file Excel: ' . $e->getMessage());
                        unlink($file_path);
                    }
                } else {
                    // Fallback to CSV parsing if PHPExcel not available
                    $this->session->set_flashdata('error', 'PHPExcel library tidak tersedia. Silakan install PHPExcel untuk menggunakan fitur import.');
                    unlink($file_path);
                }

                redirect('admin/users');
            }
        }

        // Layout configuration
        $data['sidebar_data'] = get_admin_sidebar_data('users');
        $data['header_data'] = get_admin_header_data(
            'Import Pegawai dari Excel',
            'bi-file-earmark-excel',
            [
                ['label' => 'Dashboard', 'url' => 'admin/dashboard'],
                ['label' => 'Kelola Pegawai', 'url' => 'admin/users'],
                ['label' => 'Import Excel']
            ]
        );

        $data['content_data'] = [
            'instructions' => [
                'Format file Excel harus memiliki kolom: Username, Nama Lengkap, Role (opsional)',
                'Role bisa diisi dengan "admin" atau "pegawai" (default: pegawai)',
                'Password default untuk semua user baru adalah "password123"',
                'Username harus unik dan tidak boleh kosong',
                'Nama Lengkap tidak boleh kosong'
            ],
            'sample_data' => [
                ['john_doe', 'John Doe', 'pegawai'],
                ['admin_user', 'Admin User', 'admin'],
                ['pegawai_baru', 'Pegawai Baru', ''] // Role kosong = pegawai
            ]
        ];

        $data['content_view'] = 'admin/users/import';
        $this->load->view('layouts/main', $data);
    }

    /**
     * Download Excel template for user import
     */
    public function download_template()
    {
        // Create CSV template
        $filename = 'template_import_pegawai.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        // Create output stream
        $output = fopen('php://output', 'w');

        // Add BOM for proper Excel encoding
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

        // Write headers
        fputcsv($output, ['Username', 'Nama Lengkap', 'Role']);

        // Write sample data
        fputcsv($output, ['john_doe', 'John Doe', 'pegawai']);
        fputcsv($output, ['admin_user', 'Admin User', 'admin']);
        fputcsv($output, ['pegawai_baru', 'Pegawai Baru', '']); // Empty role defaults to pegawai

        fclose($output);
        exit;
    }
}
