<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to(base_url('/'));
        }

        return view('auth/login', [
            'title' => 'Masuk - GiziMahasiswa',
            'error' => session()->getFlashdata('error'),
            'pesan' => session()->getFlashdata('pesan'),
        ]);
    }

    public function login()
    {
        $nim      = trim((string) $this->request->getPost('nim'));
        $password = (string) $this->request->getPost('password');

        if ($nim === '' || $password === '') {
            return redirect()->back()->withInput()->with('error', 'NIM dan password wajib diisi.');
        }

        $userModel = new UserModel();
        $user      = $userModel->where('nim', $nim)->first();

        if (! $user || ! password_verify($password, (string) ($user['password'] ?? ''))) {
            return redirect()->back()->withInput()->with('error', 'NIM atau password salah.');
        }

        session()->set([
            'isLoggedIn' => true,
            'user_id'    => $user['id'] ?? null,
            'nim'        => $user['nim'] ?? $nim,
            'nama'       => $user['nama'] ?? '',
        ]);

        return redirect()->to(base_url('/'))->with('pesan', 'Berhasil masuk.');
    }

    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to(base_url('/'));
        }

        return view('auth/register', [
            'title' => 'Buat Akun - GiziMahasiswa',
            'error' => session()->getFlashdata('error'),
        ]);
    }

    public function prosesRegister()
    {
        $nama     = trim((string) $this->request->getPost('nama'));
        $nim      = trim((string) $this->request->getPost('nim'));
        $password = (string) $this->request->getPost('password');
        $confirm  = (string) $this->request->getPost('password_confirmation');

        if (mb_strlen($nama) < 2) {
            return redirect()->back()->withInput()->with('error', 'Nama minimal 2 karakter.');
        }

        if (mb_strlen($nim) < 4) {
            return redirect()->back()->withInput()->with('error', 'NIM minimal 4 karakter.');
        }

        if (mb_strlen($password) < 6) {
            return redirect()->back()->withInput()->with('error', 'Password minimal 6 karakter.');
        }

        if ($password !== $confirm) {
            return redirect()->back()->withInput()->with('error', 'Konfirmasi password tidak cocok.');
        }

        $userModel = new UserModel();
        if ($userModel->where('nim', $nim)->first() !== null) {
            return redirect()->back()->withInput()->with('error', 'NIM sudah terdaftar.');
        }

        $userModel->insert([
            'nama'     => $nama,
            'nim'      => $nim,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        return redirect()->to(base_url('login'))->with('pesan', 'Akun berhasil dibuat. Silakan masuk.');
    }

    public function checkNim(): ResponseInterface
    {
        if (! $this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON([
                'available' => false,
                'message'   => 'Permintaan tidak valid.',
                'csrfHash'  => csrf_hash(),
            ]);
        }

        $nim = trim((string) $this->request->getPost('nim'));

        if (mb_strlen($nim) < 4) {
            return $this->response->setJSON([
                'available' => false,
                'message'   => 'NIM minimal 4 karakter.',
                'csrfHash'  => csrf_hash(),
            ]);
        }

        $userModel = new UserModel();
        $exists    = $userModel->where('nim', $nim)->first() !== null;

        return $this->response->setJSON([
            'available' => ! $exists,
            'message'   => $exists ? 'NIM sudah terdaftar.' : 'NIM tersedia.',
            'csrfHash'  => csrf_hash(),
        ]);
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to(base_url('login'))->with('pesan', 'Kamu sudah keluar.');
    }
}