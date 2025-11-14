<?php

namespace App\Controllers;
use App\Models\ModelUser;

class Home extends BaseController
{
    protected $ModelUser;

    public function __construct()
    {
        $this->ModelUser = new ModelUser();
    }

    public function index(): string
    {
        $data = [
            'judul' => 'Login',
        ];
        return view('v_login', $data);
    }

    public function postCekLogin()
    {
        if ($this->validate([
            'email' => [
                'label' => 'Email',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} Tidak Boleh Kosong !',
                ]
            ],
            'password' => [
                'label' => 'Password',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} Tidak Boleh Kosong !',
                ]
            ]
        ])) {
            $email = $this->request->getpost('email');
            $password = sha1($this->request->getpost('password'));
            $cek_login = $this->ModelUser->LoginUser($email, $password);
            if ($cek_login) {
                //jika login berhasil
                session()->set('id_user', $cek_login['id_user']);
                session()->set('nama_user', $cek_login['nama_user']);
                session()->set('level', $cek_login['level']);
                if ($cek_login['level'] == 1) {
                    return redirect()->to(base_url('admin'));
                } else {
                    return redirect()->to(base_url('penjualan'));
                }
            } else {
                //gagal login
                session()->setFlashdata('gagal', 'Email atau Password salah !');
                return redirect()->to(base_url('home'));
            }
        }else {
            session()->setFlashdata('errors', \Config\Services::validation()->getErrors());
            return redirect()->to(base_url('home'))->withInput('validation', \Config\Services::validation());
        }
    }

    public function postLogout()
    {
        session()->remove('id_user');
        session()->remove('nama_user');
        session()->remove('level');
        session()->setFlashdata('pesan', ' Anda Berhasil Logout');
        return redirect()->to(base_url('home'));
    }
}
