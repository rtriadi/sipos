<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Tahap_model extends CI_Model
{

    protected $table = 'master_tahap_proses';
    protected $primary_key = 'id_tahap';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_all_tahap()
    {
        $this->db->order_by('urutan', 'ASC');
        return $this->db->get($this->table)->result();
    }

    public function get_tahap_by_id($id)
    {
        return $this->db->get_where($this->table, array('id_tahap' => $id))->row();
    }

    public function get_next_tahap($current_urutan)
    {
        $this->db->where('urutan >', $current_urutan);
        $this->db->order_by('urutan', 'ASC');
        $this->db->limit(1);
        return $this->db->get($this->table)->row();
    }

    public function get_tahap_by_urutan($urutan)
    {
        return $this->db->get_where($this->table, array('urutan' => $urutan))->row();
    }

    public function create_tahap($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update_tahap($id, $data)
    {
        $this->db->where('id_tahap', $id);
        return $this->db->update($this->table, $data);
    }

    public function delete_tahap($id)
    {
        $this->db->where('id_tahap', $id);
        return $this->db->delete($this->table);
    }

    public function get_max_urutan()
    {
        $this->db->select_max('urutan');
        $result = $this->db->get($this->table)->row();
        return $result->urutan ? $result->urutan : 0;
    }
}
