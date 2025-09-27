<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Tracking_model extends CI_Model
{

    private $table = 'tracking_riwayat';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_riwayat_by_berkas($id_berkas)
    {
        $this->db->select('tr.*, mtp.nama_tahap, mtp.urutan, u1.nama_lengkap as nama_penerima, u2.nama_lengkap as nama_penyerah');
        $this->db->from($this->table . ' tr');
        $this->db->join('master_tahap_proses mtp', 'tr.id_tahap_proses = mtp.id_tahap');
        $this->db->join('users u1', 'tr.user_bertanggung_jawab = u1.id_user');
        $this->db->join('users u2', 'tr.user_penyerah = u2.id_user', 'left');
        $this->db->where('tr.id_berkas', $id_berkas);
        $this->db->order_by('tr.waktu_serah_terima', 'ASC');
        return $this->db->get()->result();
    }

    public function create_tracking($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function create_initial_tracking($id_berkas, $id_tahap, $user_id, $catatan = null)
    {
        $data = array(
            'id_berkas' => $id_berkas,
            'id_tahap_proses' => $id_tahap,
            'user_bertanggung_jawab' => $user_id,
            'user_penyerah' => null,
            'waktu_serah_terima' => date('Y-m-d H:i:s'),
            'catatan' => $catatan ? $catatan : 'Berkas masuk pertama kali'
        );
        return $this->create_tracking($data);
    }

    public function create_handover_tracking($id_berkas, $id_tahap, $user_penerima, $user_penyerah, $catatan = null)
    {
        $data = array(
            'id_berkas' => $id_berkas,
            'id_tahap_proses' => $id_tahap,
            'user_bertanggung_jawab' => $user_penerima,
            'user_penyerah' => $user_penyerah,
            'waktu_serah_terima' => date('Y-m-d H:i:s'),
            'catatan' => $catatan
        );
        return $this->create_tracking($data);
    }

    public function get_latest_tracking($id_berkas)
    {
        $this->db->select('tr.*, mtp.nama_tahap, mtp.urutan, u1.nama_lengkap as nama_penerima, u2.nama_lengkap as nama_penyerah');
        $this->db->from($this->table . ' tr');
        $this->db->join('master_tahap_proses mtp', 'tr.id_tahap_proses = mtp.id_tahap');
        $this->db->join('users u1', 'tr.user_bertanggung_jawab = u1.id_user');
        $this->db->join('users u2', 'tr.user_penyerah = u2.id_user', 'left');
        $this->db->where('tr.id_berkas', $id_berkas);
        $this->db->order_by('tr.waktu_serah_terima', 'DESC');
        $this->db->limit(1);
        return $this->db->get()->row();
    }

    public function get_tracking_statistics()
    {
        $stats = array();

        // Total perpindahan berkas
        $stats['total_perpindahan'] = $this->db->count_all($this->table);

        // Perpindahan hari ini
        $this->db->where('DATE(waktu_serah_terima)', date('Y-m-d'));
        $stats['perpindahan_hari_ini'] = $this->db->count_all_results($this->table);

        // Perpindahan minggu ini
        $this->db->where('YEARWEEK(waktu_serah_terima, 1) = YEARWEEK(CURDATE(), 1)');
        $stats['perpindahan_minggu_ini'] = $this->db->count_all_results($this->table);

        return $stats;
    }

    public function get_recent_activities($limit = 10)
    {
        $this->db->select('tr.*, bp.nomor_perkara, mtp.nama_tahap, mtp.urutan, u1.nama_lengkap as nama_penerima, u2.nama_lengkap as nama_penyerah');
        $this->db->from($this->table . ' tr');
        $this->db->join('berkas_perkara bp', 'tr.id_berkas = bp.id_berkas');
        $this->db->join('master_tahap_proses mtp', 'tr.id_tahap_proses = mtp.id_tahap');
        $this->db->join('users u1', 'tr.user_bertanggung_jawab = u1.id_user');
        $this->db->join('users u2', 'tr.user_penyerah = u2.id_user', 'left');
        $this->db->order_by('tr.waktu_serah_terima', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }

    public function get_recent_activities_by_user($user_id, $limit = 10)
    {
        $this->db->select('tr.*, bp.nomor_perkara, mtp.nama_tahap, mtp.urutan, u1.nama_lengkap as nama_penerima, u2.nama_lengkap as nama_penyerah');
        $this->db->from($this->table . ' tr');
        $this->db->join('berkas_perkara bp', 'tr.id_berkas = bp.id_berkas');
        $this->db->join('master_tahap_proses mtp', 'tr.id_tahap_proses = mtp.id_tahap');
        $this->db->join('users u1', 'tr.user_bertanggung_jawab = u1.id_user');
        $this->db->join('users u2', 'tr.user_penyerah = u2.id_user', 'left');
        $this->db->where('tr.user_bertanggung_jawab', $user_id);
        $this->db->order_by('tr.waktu_serah_terima', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }

    public function count_activities_by_user($user_id)
    {
        $this->db->where('user_bertanggung_jawab', $user_id);
        return $this->db->count_all_results($this->table);
    }

    public function get_riwayat_by_user($user_id)
    {
        $this->db->select('tr.*, bp.nomor_perkara, mtp.nama_tahap, mtp.urutan, u1.nama_lengkap as nama_penerima, u2.nama_lengkap as nama_penyerah');
        $this->db->from($this->table . ' tr');
        $this->db->join('berkas_perkara bp', 'tr.id_berkas = bp.id_berkas');
        $this->db->join('master_tahap_proses mtp', 'tr.id_tahap_proses = mtp.id_tahap');
        $this->db->join('users u1', 'tr.user_bertanggung_jawab = u1.id_user');
        $this->db->join('users u2', 'tr.user_penyerah = u2.id_user', 'left');
        $this->db->where('tr.user_bertanggung_jawab', $user_id);
        $this->db->order_by('tr.waktu_serah_terima', 'DESC');
        return $this->db->get()->result();
    }

    public function add_tracking($data)
    {
        return $this->db->insert($this->table, $data);
    }
}
