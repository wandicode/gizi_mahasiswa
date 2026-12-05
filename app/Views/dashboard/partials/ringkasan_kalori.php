<?php
/** @var float $tdeeVal */
/** @var float $bmrVal */
/** @var float $masukVal */
/** @var float $sisaVal */
/** @var float $persenVal */
?>

<div class="row gm-grid-spacious">
    <div class="col-md-4">
        <div class="card gm-card-pad h-100">
            <div class="text-muted small">Target Kalori Harian (TDEE)</div>
            <div class="stat-value text-primary mt-2">
                <?= number_format($tdeeVal, 0, ',', '.') ?> <span class="fs-6 fw-normal">Kkal</span>
            </div>
            <div class="small text-muted mt-2">
                BMR: <?= number_format($bmrVal, 0, ',', '.') ?> Kkal
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card gm-card-pad h-100">
            <div class="text-muted small">Kalori Masuk Hari Ini</div>
            <div class="stat-value text-success mt-2">
                <?= number_format($masukVal, 0, ',', '.') ?> <span class="fs-6 fw-normal">Kkal</span>
            </div>
            <div class="progress mt-3" style="height: 7px;">
                <div class="progress-bar bg-success" style="width: <?= $persenVal ?>%"></div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card gm-card-pad h-100">
            <div class="text-muted small">Sisa Kuota Kalori</div>
            <div class="stat-value <?= $sisaVal < 0 ? 'text-danger' : 'text-dark' ?> mt-2">
                <?= number_format($sisaVal, 0, ',', '.') ?> <span class="fs-6 fw-normal">Kkal</span>
            </div>
            <div class="small text-muted mt-2">
                <?= $sisaVal < 0 ? 'Melebihi target TDEE' : 'Masih tersedia untuk hari ini' ?>
            </div>
        </div>
    </div>
</div>