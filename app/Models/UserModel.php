<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $returnType = 'array';
    protected $allowedFields = [
        'name', 'email', 'password', 'phone', 'role', 'reset_token', 'reset_token_expiry',
    ];
    protected $useTimestamps = true;

    public function verifyLogin(string $email, string $password): array|false
    {
        $user = $this->where('email', strtolower($email))->first();
        return $user && password_verify($password, $user['password']) ? $user : false;
    }

    public function createResetToken(string $email): string|false
    {
        $user = $this->where('email', strtolower($email))->first();
        if (!$user) {
            return false;
        }

        $token = bin2hex(random_bytes(32));
        $this->update($user['id'], [
            'reset_token' => hash('sha256', $token),
            'reset_token_expiry' => date('Y-m-d H:i:s', strtotime('+1 hour')),
        ]);
        return $token;
    }

    public function resetPassword(string $token, string $password): bool
    {
        $user = $this->where('reset_token', hash('sha256', $token))
            ->where('reset_token_expiry >=', date('Y-m-d H:i:s'))->first();
        if (!$user) {
            return false;
        }

        return $this->update($user['id'], [
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'reset_token' => null,
            'reset_token_expiry' => null,
        ]);
    }
}
