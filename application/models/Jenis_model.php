<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Jenis_model extends CI_Model
{

    private $table = 'master_jenis_berkas';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_all_jenis()
    {
        $this->db->order_by('nama_jenis', 'ASC');
        return $this->db->get($this->table)->result();
    }

    public function get_jenis_by_id($id)
    {
        return $this->db->get_where($this->table, array('id_jenis' => $id))->row();
    }

    public function create_jenis($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update_jenis($id, $data)
    {
        $this->db->where('id_jenis', $id);
        return $this->db->update($this->table, $data);
    }

    public function delete_jenis($id)
    {
        $this->db->where('id_jenis', $id);
        return $this->db->delete($this->table);
    }

    public function count_jenis()
    {
        return $this->db->count_all($this->table);
    }
}
