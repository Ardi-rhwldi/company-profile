<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CompanyModel;

class Company extends BaseController
{
    protected $companyModel;
    protected $uploadPath = FCPATH . 'uploads/';

    public function __construct()
    {
        $this->companyModel = new CompanyModel();
    }

    private function render(string $view, array $data = [])
    {
        $data['content_view'] = view($view, $data);
        return view('admin/layout/main', $data);
    }

    public function index()
    {
        return $this->render('admin/company/index', [
            'title'   => 'Profil Perusahaan',
            'company' => $this->companyModel->getCompany(),
        ]);
    }

    public function update()
    {
        $company = $this->companyModel->getCompany();
        $id      = $company ? $company['id'] : null;

        $updateData = [
            'name'        => $this->request->getPost('name'),
            'tagline'     => $this->request->getPost('tagline'),
            'description' => $this->request->getPost('description'),
            'vision'      => $this->request->getPost('vision'),
            'mission'     => $this->request->getPost('mission'),
            'address'     => $this->request->getPost('address'),
            'email'       => $this->request->getPost('email'),
            'phone'       => $this->request->getPost('phone'),
        ];

        $logo = $this->request->getFile('logo');
        if ($logo && $logo->isValid() && !$logo->hasMoved()) {
            $logoName = $logo->getRandomName();
            $logo->move($this->uploadPath, $logoName);
            $updateData['logo'] = $logoName;
        }

        $hero = $this->request->getFile('hero_image');
        if ($hero && $hero->isValid() && !$hero->hasMoved()) {
            $heroName = $hero->getRandomName();
            $hero->move($this->uploadPath, $heroName);
            $updateData['hero_image'] = $heroName;
        }

        if ($id) {
            $this->companyModel->update($id, $updateData);
        } else {
            $this->companyModel->insert($updateData);
        }

        return redirect()->to('/admin/company')->with('success', 'Profil perusahaan berhasil diperbarui.');
    }
}
