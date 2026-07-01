<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ServiceModel;
use App\Models\GalleryModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $data = [
            'title'          => 'Dashboard',
            'total_services' => (new ServiceModel())->countAll(),
            'total_gallery'  => (new GalleryModel())->countAll(),
            'total_users'    => (new UserModel())->countAll(),
        ];
        $data['content_view'] = view('admin/dashboard', $data);
        return view('admin/layout/main', $data);
    }
}
