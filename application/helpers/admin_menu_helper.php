<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Admin Menu Helper
 * Provides centralized admin menu configuration
 */

if (!function_exists('get_admin_menu_config')) {
    /**
     * Get admin menu configuration
     * @param string $active_menu The active menu item
     * @return array Menu configuration array
     */
    function get_admin_menu_config($active_menu = '')
    {
        return [
            'brand_small' => 'Admin Panel',
            'gradient' => '#667eea 0%, #764ba2 100%',
            'menu_items' => [
                [
                    'label' => 'Dashboard',
                    'url' => 'admin/dashboard',
                    'icon' => 'bi-speedometer2',
                    'active' => ($active_menu === 'dashboard')
                ],
                [
                    'label' => 'Kelola Pegawai',
                    'url' => 'admin/users',
                    'icon' => 'bi-people',
                    'active' => ($active_menu === 'users')
                ],
                [
                    'label' => 'Tahap Proses',
                    'url' => 'admin/tahap',
                    'icon' => 'bi-list-ol',
                    'active' => ($active_menu === 'tahap')
                ],
                [
                    'label' => 'Jenis Berkas',
                    'url' => 'admin/jenis',
                    'icon' => 'bi-tags',
                    'active' => ($active_menu === 'jenis')
                ],
                [
                    'label' => 'Laporan',
                    'url' => 'admin/laporan',
                    'icon' => 'bi-graph-up',
                    'active' => ($active_menu === 'laporan')
                ],
            ],
            'user_info' => [
                'name' => get_instance()->session->userdata('nama_lengkap'),
                'logout_url' => 'auth/logout'
            ]
        ];
    }
}

if (!function_exists('get_admin_sidebar_data')) {
    /**
     * Get admin sidebar data with active menu
     * @param string $active_menu The active menu item
     * @return array Sidebar data array
     */
    function get_admin_sidebar_data($active_menu = '')
    {
        return get_admin_menu_config($active_menu);
    }
}

if (!function_exists('get_admin_header_data')) {
    /**
     * Get admin header data with breadcrumbs and actions
     * @param string $title Page title
     * @param string $icon Page icon
     * @param array $breadcrumb Breadcrumb items
     * @param array $actions Action buttons
     * @param string $subtitle Page subtitle
     * @return array Header data array
     */
    function get_admin_header_data($title = '', $icon = 'bi-file-earmark-text', $breadcrumb = [], $actions = [], $subtitle = '')
    {
        return [
            'title' => $title,
            'subtitle' => $subtitle,
            'icon' => $icon,
            'breadcrumb' => $breadcrumb,
            'actions' => $actions
        ];
    }
}
