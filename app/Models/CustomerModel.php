<?php

namespace App\Models;

use CodeIgniter\Model;

class CustomerModel extends Model
{
    protected $table      = 'customers';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'google_id',
        'name',
        'email',
        'phone',
        'address',
        'avatar',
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
}
