<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\GalleryModel;

class Gallery extends BaseController
{
    protected $galleryModel;
    protected $uploadPath = FCPATH . 'uploads/';

    public function __construct()
    {
        $this->galleryModel = new GalleryModel();
    }

    private function render(string $view, array $data = [])
    {
        $data['content_view'] = view($view, $data);
        return view('admin/layout/main', $data);
    }

    public function index()
    {
        return $this->render('admin/gallery/index', [
            'title'   => 'Galeri',
            'gallery' => $this->galleryModel->orderBy('created_at', 'DESC')->findAll(),
        ]);
    }

    public function create()
    {
        return $this->render('admin/gallery/form', ['title' => 'Tambah Foto', 'item' => null]);
    }

    public function store()
    {
        $data = [
            'title'       => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'category'    => $this->request->getPost('category'),
            'is_active'   => $this->request->getPost('is_active') ?? 1,
        ];

        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $imgName = $image->getRandomName();
            $image->move($this->uploadPath, $imgName);
            $data['image'] = $imgName;
        } else {
            return redirect()->back()->with('error', 'Gambar wajib diupload.');
        }

        $this->galleryModel->insert($data);
        return redirect()->to('/admin/gallery')->with('success', 'Foto berhasil ditambahkan.');
    }

    public function edit($id)
    {
        return $this->render('admin/gallery/form', [
            'title' => 'Edit Foto',
            'item'  => $this->galleryModel->find($id),
        ]);
    }

    public function update($id)
    {
        $data = [
            'title'       => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'category'    => $this->request->getPost('category'),
            'is_active'   => $this->request->getPost('is_active') ?? 1,
        ];

        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $imgName = $image->getRandomName();
            $image->move($this->uploadPath, $imgName);
            $data['image'] = $imgName;
        }

        $this->galleryModel->update($id, $data);
        return redirect()->to('/admin/gallery')->with('success', 'Foto berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->galleryModel->delete($id);
        return redirect()->to('/admin/gallery')->with('success', 'Foto berhasil dihapus.');
    }
}
