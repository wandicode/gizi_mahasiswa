<?php

namespace App\Controllers;

use App\Models\UserModel;

class Profil extends BaseController
{
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to(base_url('login'));
        }

        $userModel = new UserModel();
        $userId    = (int) session()->get('user_id');

        if (strtolower($this->request->getMethod()) === 'post') {
            $jk        = $this->request->getPost('jenis_kelamin') === 'P' ? 'P' : 'L';
            $usia      = (int) $this->request->getPost('usia');
            $berat     = (float) $this->request->getPost('berat_kg');
            $tinggi    = (float) $this->request->getPost('tinggi_cm');
            $aktivitas = (string) $this->request->getPost('aktivitas');

            $faktor = [
                'sedentary' => 1.2,
                'light'     => 1.375,
                'moderate'  => 1.55,
                'active'    => 1.725,
            ];
            $multiplier = $faktor[$aktivitas] ?? 1.375;

            $bmrRaw = (10 * $berat) + (6.25 * $tinggi) - (5 * $usia);
            $bmr    = round(($jk === 'L') ? ($bmrRaw + 5) : ($bmrRaw - 161));
            $tdee   = round($bmr * $multiplier);

            $userModel->update($userId, [
                'jenis_kelamin' => $jk,
                'usia'          => $usia,
                'berat_kg'      => $berat,
                'tinggi_cm'     => $tinggi,
                'aktivitas'     => $aktivitas,
                'bmr'           => $bmr,
                'tdee'          => $tdee,
            ]);

            session()->setFlashdata('pesan', 'Profil tersimpan! Target kalori harian (TDEE) Anda: ' . number_format($tdee, 0, ',', '.') . ' Kkal.');
            return redirect()->to(base_url('/'));
        }

        return view('profil/index', [
            'title' => 'Profil & Kalkulator BMR/TDEE',
            'user'  => $userModel->find($userId),
            'pesan' => session()->getFlashdata('pesan'),
        ]);
    }
}