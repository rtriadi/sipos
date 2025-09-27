<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Berkas_model extends CI_Model
{

    private $table = 'berkas_perkara';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_all_berkas()
    {
        $this->db->select('bp.*, mj.nama_jenis, mtp.nama_tahap, mtp.urutan, u.nama_lengkap as penanggung_jawab');
        $this->db->from($this->table . ' bp');
        $this->db->join('master_jenis_berkas mj', 'bp.id_jenis = mj.id_jenis');
        $this->db->join('master_tahap_proses mtp', 'bp.posisi_tahap_id = mtp.id_tahap');
        $this->db->join('users u', 'bp.posisi_user_id = u.id_user');
        $this->db->order_by('bp.tanggal_masuk', 'DESC');
        return $this->db->get()->result();
    }

    public function get_berkas_by_id($id)
    {
        $this->db->select('bp.*, mj.nama_jenis, mtp.nama_tahap, mtp.urutan, u.nama_lengkap as penanggung_jawab');
        $this->db->from($this->table . ' bp');
        $this->db->join('master_jenis_berkas mj', 'bp.id_jenis = mj.id_jenis');
        $this->db->join('master_tahap_proses mtp', 'bp.posisi_tahap_id = mtp.id_tahap');
        $this->db->join('users u', 'bp.posisi_user_id = u.id_user');
        $this->db->where('bp.id_berkas', $id);
        return $this->db->get()->row();
    }

    public function get_berkas_by_nomor($nomor_perkara)
    {
        $this->db->select('bp.*, mj.nama_jenis, mtp.nama_tahap, mtp.urutan, u.nama_lengkap as penanggung_jawab');
        $this->db->from($this->table . ' bp');
        $this->db->join('master_jenis_berkas mj', 'bp.id_jenis = mj.id_jenis');
        $this->db->join('master_tahap_proses mtp', 'bp.posisi_tahap_id = mtp.id_tahap');
        $this->db->join('users u', 'bp.posisi_user_id = u.id_user');
        $this->db->where('bp.nomor_perkara', $nomor_perkara);
        return $this->db->get()->row();
    }

    public function get_berkas_by_user($user_id)
    {
        $this->db->select('bp.*, mj.nama_jenis, mtp.nama_tahap, mtp.urutan, u.nama_lengkap as penanggung_jawab');
        $this->db->from($this->table . ' bp');
        $this->db->join('master_jenis_berkas mj', 'bp.id_jenis = mj.id_jenis');
        $this->db->join('master_tahap_proses mtp', 'bp.posisi_tahap_id = mtp.id_tahap');
        $this->db->join('users u', 'bp.posisi_user_id = u.id_user');
        $this->db->where('bp.posisi_user_id', $user_id);
        $this->db->order_by('bp.tanggal_masuk', 'DESC');
        return $this->db->get()->result();
    }

    public function get_berkas_aktif_by_user($user_id)
    {
        $this->db->select('bp.*, mj.nama_jenis, mtp.nama_tahap, mtp.urutan, u.nama_lengkap as penanggung_jawab');
        $this->db->from($this->table . ' bp');
        $this->db->join('master_jenis_berkas mj', 'bp.id_jenis = mj.id_jenis');
        $this->db->join('master_tahap_proses mtp', 'bp.posisi_tahap_id = mtp.id_tahap');
        $this->db->join('users u', 'bp.posisi_user_id = u.id_user');
        $this->db->where('bp.posisi_user_id', $user_id);
        $this->db->where('bp.status_berkas', 'aktif');
        $this->db->order_by('bp.tanggal_masuk', 'DESC');
        return $this->db->get()->result();
    }

    public function get_berkas_selesai_by_user($user_id)
    {
        $this->db->select('bp.*, mj.nama_jenis, mtp.nama_tahap, mtp.urutan, u.nama_lengkap as penanggung_jawab');
        $this->db->from($this->table . ' bp');
        $this->db->join('master_jenis_berkas mj', 'bp.id_jenis = mj.id_jenis');
        $this->db->join('master_tahap_proses mtp', 'bp.posisi_tahap_id = mtp.id_tahap');
        $this->db->join('users u', 'bp.posisi_user_id = u.id_user');
        $this->db->where('bp.posisi_user_id', $user_id);
        $this->db->where('bp.status_berkas', 'selesai');
        $this->db->order_by('bp.tanggal_masuk', 'DESC');
        return $this->db->get()->result();
    }

    public function search_berkas_by_user($keyword, $user_id)
    {
        $this->db->select('bp.*, mj.nama_jenis, mtp.nama_tahap, mtp.urutan, u.nama_lengkap as penanggung_jawab');
        $this->db->from($this->table . ' bp');
        $this->db->join('master_jenis_berkas mj', 'bp.id_jenis = mj.id_jenis');
        $this->db->join('master_tahap_proses mtp', 'bp.posisi_tahap_id = mtp.id_tahap');
        $this->db->join('users u', 'bp.posisi_user_id = u.id_user');
        $this->db->where('bp.posisi_user_id', $user_id);
        $this->db->like('bp.nomor_perkara', $keyword);
        $this->db->order_by('bp.tanggal_masuk', 'DESC');
        return $this->db->get()->result();
    }

    public function create_berkas($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update_berkas($id, $data)
    {
        $this->db->where('id_berkas', $id);
        return $this->db->update($this->table, $data);
    }

    public function update_posisi_berkas($id, $user_id, $tahap_id)
    {
        $data = array(
            'posisi_user_id' => $user_id,
            'posisi_tahap_id' => $tahap_id
        );
        $this->db->where('id_berkas', $id);
        return $this->db->update($this->table, $data);
    }

    public function search_berkas($keyword)
    {
        $this->db->select('bp.*, mj.nama_jenis, mtp.nama_tahap, mtp.urutan, u.nama_lengkap as penanggung_jawab');
        $this->db->from($this->table . ' bp');
        $this->db->join('master_jenis_berkas mj', 'bp.id_jenis = mj.id_jenis');
        $this->db->join('master_tahap_proses mtp', 'bp.posisi_tahap_id = mtp.id_tahap');
        $this->db->join('users u', 'bp.posisi_user_id = u.id_user');
        $this->db->like('bp.nomor_perkara', $keyword);
        $this->db->order_by('bp.tanggal_masuk', 'DESC');
        return $this->db->get()->result();
    }

    public function count_berkas_by_status($status = null)
    {
        if ($status) {
            $this->db->where('status_berkas', $status);
        }
        return $this->db->count_all_results($this->table);
    }

    public function count_berkas_by_tahap($tahap_id)
    {
        $this->db->where('posisi_tahap_id', $tahap_id);
        $this->db->where('status_berkas', 'aktif');
        return $this->db->count_all_results($this->table);
    }

    public function get_berkas_statistics()
    {
        $stats = array();

        // Total berkas
        $stats['total'] = $this->db->count_all($this->table);

        // Berkas aktif
        $this->db->where('status_berkas', 'aktif');
        $stats['aktif'] = $this->db->count_all_results($this->table);

        // Berkas selesai
        $this->db->where('status_berkas', 'selesai');
        $stats['selesai'] = $this->db->count_all_results($this->table);

        // Berkas ditunda
        $this->db->where('status_berkas', 'ditunda');
        $stats['ditunda'] = $this->db->count_all_results($this->table);

        return $stats;
    }
}
