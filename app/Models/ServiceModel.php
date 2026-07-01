<?php

namespace App\Models;

use CodeIgniter\Model;

class ServiceModel extends Model
{
    protected $table      = 'services';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'title', 'description', 'icon', 'image', 'is_active', 'sort_order'
    ];
    protected $useTimestamps = true;

    public function getActive()
    {
        return $this->where('is_active', 1)->orderBy('sort_order', 'ASC')->findAll();
    }
}
