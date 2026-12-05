<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Masuk - GiziMahasiswa') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f7f6;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
        }
    </style>
</head>
<body>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card p-4">
                <div class="text-center mb-4">
                    <h4 class="fw-bold text-success mb-1">🥗 GiziMahasiswa</h4>
                    <p class="text-muted small mb-0">Masuk menggunakan <strong>Nama</strong> dan <strong>NIM</strong></p>
                </div>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger small rounded-3">
                        <?= esc($error) ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($pesan)): ?>
                    <div class="alert alert-success small rounded-3">
                        <?= esc($pesan) ?>
                    </div>
                <?php endif; ?>

                <form method="post" action="<?= base_url('auth/login') ?>">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="nama" class="form-label fw-semibold small">Nama</label>
                        <input type="text" id="nama" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required autofocus>
                    </div>

                    <div class="mb-4">
                        <label for="nim" class="form-label fw-semibold small">NIM</label>
                        <input type="text" id="nim" name="nim" class="form-control" placeholder="Masukkan NIM" required>
                    </div>

                    <button type="submit" class="btn btn-success w-100 rounded-pill fw-semibold py-2">
                        Masuk
                    </button>
                </form>

                </form>

<!-- BUAT AKUN BARU -->

                <div class="text-center mt-3 small text-muted">
                    Belum punya akun?
                    <a href="<?= base_url('auth/register') ?>" class="text-success fw-semibold text-decoration-none">
                        Buat Akun
                    </a>
                </div>
            </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>