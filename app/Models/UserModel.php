<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'username',
        'email',
        'password_hash',
        'role',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Authenticate user credentials
     */
    public function authenticate(string $usernameOrEmail, string $password): ?array
    {
        $user = $this->where('username', $usernameOrEmail)
                     ->orWhere('email', $usernameOrEmail)
                     ->first();

        if ($user && password_verify($password, $user['password_hash'])) {
            return $user;
        }

        return null;
    }
}
