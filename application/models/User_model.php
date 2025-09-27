<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * User Model
 * Handles user-related database operations
 * Follows SOLID principles with single responsibility
 */
class User_model extends MY_Model
{
    protected $table = 'users';
    protected $primary_key = 'id_user';
    protected $fillable = ['username', 'password', 'nama_lengkap', 'role'];
    protected $timestamps = false; // Users table doesn't have timestamps

    /**
     * Get all users with ordering
     * @return array
     */
    public function get_all_users()
    {
        return $this->get_all([], 'id_user', 'DESC');
    }

    /**
     * Get user by ID (backward compatibility)
     * @param int $id
     * @return object|null
     */
    public function get_user_by_id($id)
    {
        return $this->get_by_id($id);
    }

    /**
     * Get user by username
     * @param string $username
     * @return object|null
     */
    public function get_user_by_username($username)
    {
        $result = $this->get_all(['username' => $username]);
        return !empty($result) ? $result[0] : null;
    }

    /**
     * Get list of pegawai users
     * @return array
     */
    public function get_pegawai_list()
    {
        return $this->get_all(['role' => 'pegawai'], 'nama_lengkap', 'ASC');
    }

    /**
     * Create user with password hashing
     * @param array $data
     * @return bool
     */
    public function create_user($data)
    {
        // Hash password before creating
        if (isset($data['password'])) {
            $data['password'] = $this->hash_password($data['password']);
        }
        return parent::create($data);
    }

    /**
     * Update user with password hashing
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update_user($id, $data)
    {
        // Hash password if provided and not empty
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = $this->hash_password($data['password']);
        } else {
            unset($data['password']); // Don't update password if empty
        }
        return parent::update($id, $data);
    }

    /**
     * Verify user password
     * @param string $username
     * @param string $password
     * @return object|false
     */
    public function verify_password($username, $password)
    {
        $user = $this->get_user_by_username($username);
        if ($user && $this->check_password($password, $user->password)) {
            return $user;
        }
        return false;
    }

    /**
     * Count all users
     * @return int
     */
    public function count_users()
    {
        return parent::count_all();
    }

    /**
     * Count pegawai users
     * @return int
     */
    public function count_pegawai()
    {
        return $this->count_all(['role' => 'pegawai']);
    }

    /**
     * Hash password using bcrypt
     * @param string $password
     * @return string
     */
    private function hash_password($password)
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    /**
     * Check password against hash
     * @param string $password
     * @param string $hash
     * @return bool
     */
    private function check_password($password, $hash)
    {
        return password_verify($password, $hash);
    }
}
