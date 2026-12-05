<?php

namespace App\Controllers\Makanan;

use App\Controllers\BaseController;
use App\Models\LogMakananModel;

class HapusLogMakanan extends BaseController
{
    public function index(int $id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to(base_url('login'));
        }

        $logModel = new LogMakananModel();
        $userId   = (int) session()->get('user_id');

        $logModel->where('id', $id)->where('user_id', $userId)->delete();
        session()->setFlashdata('pesan', 'Catatan konsumsi berhasil dihapus.');

        return redirect()->to(base_url('/'));
    }
}