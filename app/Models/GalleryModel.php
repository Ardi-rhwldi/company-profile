<?php

namespace App\Models;

use CodeIgniter\Model;

class GalleryModel extends Model
{
    protected $table      = 'gallery';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'title', 'description', 'image', 'category', 'is_active'
    ];
    protected $useTimestamps = true;

    public function getActive()
    {
        return $this->where('is_active', 1)->orderBy('created_at', 'DESC')->findAll();
    }

    public function getCategories()
    {
        return $this->select('category')->distinct()->where('is_active', 1)->findAll();
    }
}
