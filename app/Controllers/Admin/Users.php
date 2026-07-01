<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Users extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    private function render(string $view, array $data = [])
    {
        $data['content_view'] = view($view, $data);
        return view('admin/layout/main', $data);
    }

    public function index()
    {
        return $this->render('admin/users/index', [
            'title' => 'User Admin',
            'users' => $this->userModel->findAll(),
        ]);
    }

    public function create()
    {
        return $this->render('admin/users/form', ['title' => 'Tambah User', 'user' => null]);
    }

    public function store()
    {
        $data = [
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => $this->request->getPost('role'),
        ];

        if ($this->userModel->where('email', $data['email'])->first()) {
            return redirect()->back()->with('error', 'Email sudah digunakan.');
        }

        $this->userModel->insert($data);
        return redirect()->to('/admin/users')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit($id)
    {
        return $this->render('admin/users/form', [
            'title' => 'Edit User',
            'user'  => $this->userModel->find($id),
        ]);
    }

    public function update($id)
    {
        $data = [
            'name'  => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'role'  => $this->request->getPost('role'),
        ];

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $this->userModel->update($id, $data);
        return redirect()->to('/admin/users')->with('success', 'User berhasil diperbarui.');
    }

    public function delete($id)
    {
        if ($id == session()->get('admin_id')) {
            return redirect()->back()->with('error', 'Tidak bisa menghapus akun sendiri.');
        }
        $this->userModel->delete($id);
        return redirect()->to('/admin/users')->with('success', 'User berhasil dihapus.');
    }
}
