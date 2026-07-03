<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = true;
    protected $protectFields = true;
    protected $allowedFields = [
        'username',
        'email',
        'password',
        'full_name',
        'phone',
        'address',
        'role',
        'is_active',
        'last_login',
        'reset_token',
        'reset_token_expiry'
    ];
    
    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
    
    // Validation rules
    protected $validationRules = [
        'username' => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
        'email' => 'required|valid_email|is_unique[users.email]',
        'password' => 'required|min_length[6]',
        'full_name' => 'permit_empty|min_length[3]|max_length[100]',
        'phone' => 'permit_empty|min_length[10]|max_length[15]',
        'role' => 'in_list[user,admin]'
    ];
    
    protected $validationMessages = [
        'username' => [
            'required' => 'Username harus diisi',
            'min_length' => 'Username minimal 3 karakter',
            'is_unique' => 'Username sudah digunakan'
        ],
        'email' => [
            'required' => 'Email harus diisi',
            'valid_email' => 'Email tidak valid',
            'is_unique' => 'Email sudah terdaftar'
        ],
        'password' => [
            'required' => 'Password harus diisi',
            'min_length' => 'Password minimal 6 karakter'
        ]
    ];
    
    protected $skipValidation = false;
    
    /**
     * Hash password before insert
     */
    protected function beforeInsert(array $data)
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }
        return $data;
    }
    
    /**
     * Hash password before update
     */
    protected function beforeUpdate(array $data)
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }
        return $data;
    }
    
    /**
     * Verify user login
     */
    public function verifyLogin($email, $password)
    {
        $user = $this->where('email', $email)
                     ->where('is_active', 1)
                     ->first();
        
        if ($user && password_verify($password, $user['password'])) {
            // Update last login
            $this->update($user['id'], ['last_login' => date('Y-m-d H:i:s')]);
            return $user;
        }
        
        return false;
    }
    
    /**
     * Create reset password token
     */
    public function createResetToken($email)
    {
        $user = $this->where('email', $email)->first();
        
        if ($user) {
            $token = bin2hex(random_bytes(32));
            $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            $this->update($user['id'], [
                'reset_token' => $token,
                'reset_token_expiry' => $expiry
            ]);
            
            return $token;
        }
        
        return false;
    }
    
    /**
     * Verify reset token
     */
    public function verifyResetToken($token)
    {
        return $this->where('reset_token', $token)
                    ->where('reset_token_expiry >', date('Y-m-d H:i:s'))
                    ->first();
    }
    
    /**
     * Reset password
     */
    public function resetPassword($token, $newPassword)
    {
        $user = $this->verifyResetToken($token);
        
        if ($user) {
            $this->update($user['id'], [
                'password' => password_hash($newPassword, PASSWORD_DEFAULT),
                'reset_token' => null,
                'reset_token_expiry' => null
            ]);
            return true;
        }
        
        return false;
    }
    
    /**
     * Get user by ID with orders count
     */
    public function getUserWithStats($userId)
    {
        $db = \Config\Database::connect();
        
        $user = $this->find($userId);
        
        if ($user) {
            // Get orders count
            $ordersCount = $db->table('orders')
                              ->where('user_id', $userId)
                              ->countAllResults();
            
            // Get total spent
            $totalSpent = $db->table('orders')
                             ->select('SUM(total) as total')
                             ->where('user_id', $userId)
                             ->where('status', 'completed')
                             ->get()
                             ->getRow()
                             ->total ?? 0;
            
            $user['orders_count'] = $ordersCount;
            $user['total_spent'] = $totalSpent;
        }
        
        return $user;
    }
    
    /**
     * Get all active users
     */
    public function getActiveUsers()
    {
        return $this->where('is_active', 1)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }
    
    /**
     * Deactivate user account
     */
    public function deactivateUser($userId)
    {
        return $this->update($userId, ['is_active' => 0]);
    }
    
    /**
     * Activate user account
     */
    public function activateUser($userId)
    {
        return $this->update($userId, ['is_active' => 1]);
    }
    
    /**
     * Update user profile
     */
    public function updateProfile($userId, $data)
    {
        $allowedFields = ['full_name', 'phone', 'address'];
        $updateData = array_intersect_key($data, array_flip($allowedFields));
        
        if (!empty($updateData)) {
            return $this->update($userId, $updateData);
        }
        
        return false;
    }
    
    /**
     * Change user password
     */
    public function changePassword($userId, $oldPassword, $newPassword)
    {
        $user = $this->find($userId);
        
        if ($user && password_verify($oldPassword, $user['password'])) {
            return $this->update($userId, [
                'password' => password_hash($newPassword, PASSWORD_DEFAULT)
            ]);
        }
        
        return false;
    }
    
    /**
     * Search users
     */
    public function searchUsers($keyword)
    {
        return $this->groupStart()
                    ->like('username', $keyword)
                    ->orLike('email', $keyword)
                    ->orLike('full_name', $keyword)
                    ->groupEnd()
                    ->findAll();
    }
}