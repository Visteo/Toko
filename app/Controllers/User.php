<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ModelUser;

class User extends BaseController
{
    protected $ModelUser;

    public function __construct()
    {
        $this->ModelUser = new ModelUser();
    }

    public function index()
    {
        $data = [
            'judul' => 'Master Data',
            'subjudul' => 'User',
            'menu' => 'masterdata',
            'submenu' => 'user',
            'page' => 'v_user',
            'user' => $this->ModelUser->AllData(),
        ];
        return view('v_template', $data);
    }

    public function postInsertData()
    {
        $data = [
            'nama_user' => $this->request->getPost('nama_user'),
            'email' => $this->request->getPost('email'),
            'password' => sha1($this->request->getPost('password')),
            'level' => $this->request->getPost('level'),
        ];
        $this->ModelUser->InsertData($data);
        session()->setFlashdata('pesan', ' Data Berhasil Ditambahkan');
        return redirect()->to('user');
    }

    public function postUpdateData($id_user)
    {
        $data = [
            'id_user' => $id_user,
            'nama_user' => $this->request->getPost('nama_user'),
            'email' => $this->request->getPost('email'),
            'level' => $this->request->getPost('level'),
        ];
        // --- START: LOGIKA BARU UNTUK UPDATE PASSWORD ---
        $new_password = $this->request->getPost('password');
        // Periksa apakah field password diisi. 
        // Jika diisi, hash password baru dengan sha1 dan masukkan ke array $data.
        // Jika field kosong, biarkan password lama tetap di database (tidak ada di array $data).
        if (!empty($new_password)) {
            $data['password'] = sha1($new_password);
        }
        $this->ModelUser->UpdateData($data);
        session()->setFlashdata('pesan', ' Data Berhasil Update');
        return redirect()->to('user');
    }

    public function postDeleteData($id_user)
    {
        $data = [
            'id_user' => $id_user,
        ];
        $this->ModelUser->DeleteData($data);
        session()->setFlashdata('pesan', ' Data Berhasil Dihapus');
        return redirect()->to('user');
    }
}