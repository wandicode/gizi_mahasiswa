<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\LogMakananModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to(base_url('login'));
        }

        $userModel = new UserModel();
        $logModel  = new LogMakananModel();

        $userId  = (int) session()->get('user_id');
        $tanggal = date('Y-m-d');

        $user  = $userModel->find($userId);
        $rekap = $logModel->getRekapHarian($userId, $tanggal);
        $logs  = $logModel->getLogHarian($userId, $tanggal);

        $tdee        = (float) ($user['tdee'] ?? 2000);
        $kaloriMasuk = (float) ($rekap['kal'] ?? 0);
        $sisaKalori  = $tdee - $kaloriMasuk;
        $persen      = ($tdee > 0) ? min(100, round(($kaloriMasuk / $tdee) * 100)) : 0;

        return view('dashboard/index', [
            'title'       => 'Dashboard Gizi Harian',
            'user'        => $user,
            'rekap'       => $rekap,
            'logs'        => $logs,
            'tdee'        => $tdee,
            'kaloriMasuk' => $kaloriMasuk,
            'sisaKalori'  => $sisaKalori,
            'persen'      => $persen,
            'tanggal'     => $tanggal,
            'pesan'       => session()->getFlashdata('pesan'),
        ]);
    }
}