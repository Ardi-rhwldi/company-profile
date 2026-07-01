<?php

namespace App\Controllers;

use App\Models\CompanyModel;
use App\Models\ServiceModel;
use App\Models\GalleryModel;

class Home extends BaseController
{
    protected $companyModel;
    protected $serviceModel;
    protected $galleryModel;

    public function __construct()
    {
        $this->companyModel = new CompanyModel();
        $this->serviceModel = new ServiceModel();
        $this->galleryModel = new GalleryModel();
    }

    public function index()
    {
        $data = [
            'title'    => 'Home',
            'company'  => $this->companyModel->getCompany(),
            'services' => $this->serviceModel->getActive(),
            'gallery'  => $this->galleryModel->where('is_active', 1)->orderBy('created_at', 'DESC')->findAll(6),
        ];
        return view('frontend/home', $data);
    }

    public function about()
    {
        $data = [
            'title'   => 'Tentang Kami',
            'company' => $this->companyModel->getCompany(),
        ];
        return view('frontend/about', $data);
    }

    public function services()
    {
        $data = [
            'title'    => 'Produk & Layanan',
            'company'  => $this->companyModel->getCompany(),
            'services' => $this->serviceModel->getActive(),
        ];
        return view('frontend/services', $data);
    }

    public function gallery()
    {
        $data = [
            'title'      => 'Galeri',
            'company'    => $this->companyModel->getCompany(),
            'gallery'    => $this->galleryModel->getActive(),
            'categories' => $this->galleryModel->getCategories(),
        ];
        return view('frontend/gallery', $data);
    }

    public function contact()
    {
        $data = [
            'title'   => 'Kontak',
            'company' => $this->companyModel->getCompany(),
        ];
        return view('frontend/contact', $data);
    }
}
