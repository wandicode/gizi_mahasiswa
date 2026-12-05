<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to(base_url('/'));
        }

        return view('auth/login', [
            'title' => 'Masuk Mahasiswa - GiziMahasiswa',
            'error' => session()->getFlashdata('error'),
            'pesan' => session()->getFlashdata('pesan'),
        ]);
    }

    public function login()
    {
        $nama = trim((string) $this->request->getPost('nama'));
        $nim  = trim((string) $this->request->getPost('nim'));

        if ($nama === '' || $nim === '') {
            session()->setFlashdata('error', 'Nama dan NIM wajib diisi.');
            return redirect()->to(base_url('login'));
        }

        $userModel = new UserModel();
        $user      = $userModel->where('nim', $nim)->first();

        if (!$user) {
            session()->setFlashdata('error', 'Akun dengan NIM tersebut belum terdaftar. Silakan klik Buat Akun terlebih dahulu.');
            return redirect()->to(base_url('login'));
        }

        if (mb_strtolower(trim((string) $user['nama'])) !== mb_strtolower($nama)) {
            session()->setFlashdata('error', 'Nama tidak sesuai dengan NIM yang terdaftar. Periksa kembali Nama dan NIM Anda.');
            return redirect()->to(base_url('login'));
        }

        session()->set([
            'user_id'    => (int) $user['id'],
            'nama'       => $user['nama'],
            'nim'        => $user['nim'],
            'isLoggedIn' => true,
        ]);

        session()->setFlashdata('pesan', "Selamat datang, {$user['nama']} ({$user['nim']})!");
        return redirect()->to(base_url('/'));
    }

    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to(base_url('/'));
        }

        return view('auth/register', [
            'title'  => 'Buat Akun Mahasiswa - GiziMahasiswa',
            'errors' => session()->getFlashdata('errors') ?? [],
        ]);
    }


// PROSES REGISTER
    public function prosesRegister()
    {
        $rules = [
            'nama' => 'required|min_length[2]|max_length[100]',
            'nim'  => 'required|min_length[3]|max_length[30]|is_unique[users.nim]',
        ];

        $messages = [
            'nama' => [
                'required'   => 'Nama wajib diisi.',
                'min_length' => 'Nama minimal 2 karakter.',
            ],
            'nim' => [
                'required'  => 'NIM wajib diisi.',
                'is_unique' => 'NIM ini sudah terdaftar. Silakan masuk menggunakan Nama dan NIM Anda.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->to(base_url('register'))
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $nama = trim((string) $this->request->getPost('nama'));
        $nim  = trim((string) $this->request->getPost('nim'));

        $userModel = new UserModel();
        $userModel->insert([
            'nama'     => $nama,
            'nim'      => $nim,
            'password' => password_hash($nim, PASSWORD_DEFAULT),
        ]);

        session()->setFlashdata('pesan', 'Akun berhasil dibuat! Silakan masuk menggunakan Nama dan NIM.');
        return redirect()->to(base_url('login'));
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('login'));
    }
}