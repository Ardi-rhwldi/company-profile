<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'users';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'name',
        'email',
        'password',
        'role',
        // OAuth fields
        'google_id',
        'avatar',
        'login_type',
        'last_login',
        'is_active',
    ];

    protected $useTimestamps = true;

    // -------------------------------------------------------
    // Helpers
    // -------------------------------------------------------

    public function findByEmail(string $email)
    {
        return $this->where('email', $email)->first();
    }

    public function findByGoogleId(string $googleId)
    {
        return $this->where('google_id', $googleId)->first();
    }

    public function updateLastLogin(int $id): void
    {
        $this->update($id, ['last_login' => date('Y-m-d H:i:s')]);
    }
}
