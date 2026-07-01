<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ServiceModel;

class Services extends BaseController
{
    protected $serviceModel;
    protected $uploadPath = FCPATH . 'uploads/';

    public function __construct()
    {
        $this->serviceModel = new ServiceModel();
    }

    private function render(string $view, array $data = [])
    {
        $data['content_view'] = view($view, $data);
        return view('admin/layout/main', $data);
    }

    public function index()
    {
        return $this->render('admin/services/index', [
            'title'    => 'Layanan / Produk',
            'services' => $this->serviceModel->orderBy('sort_order', 'ASC')->findAll(),
        ]);
    }

    public function create()
    {
        return $this->render('admin/services/form', ['title' => 'Tambah Layanan', 'service' => null]);
    }

    public function store()
    {
        $data = [
            'title'       => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'icon'        => $this->request->getPost('icon'),
            'is_active'   => $this->request->getPost('is_active') ?? 1,
            'sort_order'  => $this->request->getPost('sort_order') ?? 0,
        ];

        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $imgName = $image->getRandomName();
            $image->move($this->uploadPath, $imgName);
            $data['image'] = $imgName;
        }

        $this->serviceModel->insert($data);
        return redirect()->to('/admin/services')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        return $this->render('admin/services/form', [
            'title'   => 'Edit Layanan',
            'service' => $this->serviceModel->find($id),
        ]);
    }

    public function update($id)
    {
        $data = [
            'title'       => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'icon'        => $this->request->getPost('icon'),
            'is_active'   => $this->request->getPost('is_active') ?? 1,
            'sort_order'  => $this->request->getPost('sort_order') ?? 0,
        ];

        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $imgName = $image->getRandomName();
            $image->move($this->uploadPath, $imgName);
            $data['image'] = $imgName;
        }

        $this->serviceModel->update($id, $data);
        return redirect()->to('/admin/services')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->serviceModel->delete($id);
        return redirect()->to('/admin/services')->with('success', 'Layanan berhasil dihapus.');
    }
}
