<?php

namespace App\Models;

use CodeIgniter\Model;

class CompanyModel extends Model
{
    protected $table      = 'company';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'name', 'tagline', 'description', 'vision', 'mission',
        'address', 'email', 'phone', 'logo', 'hero_image'
    ];
    protected $useTimestamps = true;

    public function getCompany()
    {
        return $this->first();
    }
}
