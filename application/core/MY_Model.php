<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * CRUD Interface
 * Defines standard CRUD operations
 */
interface CrudInterface
{
    /**
     * Get all records
     * @return array
     */
    public function get_all();

    /**
     * Get record by ID
     * @param int $id
     * @return object|null
     */
    public function get_by_id($id);

    /**
     * Create new record
     * @param array $data
     * @return bool
     */
    public function create($data);

    /**
     * Update existing record
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data);

    /**
     * Delete record
     * @param int $id
     * @return bool
     */
    public function delete($id);

    /**
     * Count total records
     * @return int
     */
    public function count_all();
}

/**
 * Base Model Class
 * Provides common CRUD operations following SOLID principles
 */
class MY_Model extends CI_Model implements CrudInterface
{
    protected $table;
    protected $primary_key = 'id';
    protected $fillable = [];
    protected $timestamps = true;

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Get all records with optional conditions
     * @param array $where
     * @param string $order_by
     * @param string $order_direction
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function get_all($where = [], $order_by = null, $order_direction = 'ASC', $limit = null, $offset = null)
    {
        if (!empty($where)) {
            $this->db->where($where);
        }

        if ($order_by) {
            $this->db->order_by($order_by, $order_direction);
        }

        if ($limit) {
            $this->db->limit($limit, $offset);
        }

        return $this->db->get($this->table)->result();
    }

    /**
     * Get record by primary key
     * @param int $id
     * @return object|null
     */
    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, [$this->primary_key => $id])->row();
    }

    /**
     * Create new record
     * @param array $data
     * @return bool
     */
    public function create($data)
    {
        // Filter data to only allow fillable fields
        if (!empty($this->fillable)) {
            $data = array_intersect_key($data, array_flip($this->fillable));
        }

        // Add timestamps if enabled
        if ($this->timestamps) {
            $data['created_at'] = date('Y-m-d H:i:s');
            $data['updated_at'] = date('Y-m-d H:i:s');
        }

        return $this->db->insert($this->table, $data);
    }

    /**
     * Update existing record
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data)
    {
        // Filter data to only allow fillable fields
        if (!empty($this->fillable)) {
            $data = array_intersect_key($data, array_flip($this->fillable));
        }

        // Add updated timestamp if enabled
        if ($this->timestamps) {
            $data['updated_at'] = date('Y-m-d H:i:s');
        }

        $this->db->where($this->primary_key, $id);
        return $this->db->update($this->table, $data);
    }

    /**
     * Delete record
     * @param int $id
     * @return bool
     */
    public function delete($id)
    {
        $this->db->where($this->primary_key, $id);
        return $this->db->delete($this->table);
    }

    /**
     * Count total records
     * @param array $where
     * @return int
     */
    public function count_all($where = [])
    {
        if (!empty($where)) {
            $this->db->where($where);
        }
        return $this->db->count_all_results($this->table);
    }

    /**
     * Check if record exists
     * @param int $id
     * @return bool
     */
    public function exists($id)
    {
        $this->db->where($this->primary_key, $id);
        return $this->db->count_all_results($this->table) > 0;
    }

    /**
     * Get paginated results
     * @param int $limit
     * @param int $offset
     * @param array $where
     * @param string $order_by
     * @param string $order_direction
     * @return array
     */
    public function paginate($limit, $offset, $where = [], $order_by = null, $order_direction = 'ASC')
    {
        return $this->get_all($where, $order_by, $order_direction, $limit, $offset);
    }
}
