<?php
/** @var float $karboVal */
/** @var float $proteinVal */
/** @var float $lemakVal */
/** @var float $totalMakro */
/** @var float $masukVal */
/** @var float $tdeeVal */
/** @var float $sisaGrafik */
?>

<link rel="stylesheet" href="<?= base_url('assets/css/diagram.css') ?>">

<div class="row gm-grid-spacious">
    <div class="col-md-6">
        <div class="card gm-card-pad-lg h-100">
            <h5 class="fw-bold mb-1">Diagram Komposisi Makronutrisi</h5>
            <p class="text-muted small mb-4">Perbandingan porsi gram Karbohidrat, Protein, dan Lemak hari ini</p>

            <div class="gm-chart-wrap">
                <svg id="svgChartMakro" class="gm-chevron-svg" viewBox="-140 -140 280 280" role="img" aria-label="Diagram Komposisi Makronutrisi"></svg>
                <?php if ($totalMakro <= 0): ?>
                    <div class="gm-chart-empty">
                        Belum ada data<br>makronutrisi
                    </div>

<!-- ------------------------ MASKOT DIAGRAM 1 -------------------------- -->
                <?php else: ?>
                    <?= view('dashboard/partials/mascot_chart', [
                        'mascotId'   => 'makro',
                        'mascotAria' => 'Sentuh karakter maskot di Diagram Komposisi Makronutrisi',
                    ]) ?>
                <?php endif; ?>
<!-------------------------- MASKOT DIAGRAM 1 -------------------------- -->

            </div>

            <div class="row text-center gm-chart-legend g-3">
                <div class="col-4">
                    <div class="small text-muted">Karbohidrat</div>
                    <div class="fw-bold text-warning mt-1"><?= number_format($karboVal, 1) ?> g</div>
                </div>
                <div class="col-4">
                    <div class="small text-muted">Protein</div>
                    <div class="fw-bold text-info mt-1"><?= number_format($proteinVal, 1) ?> g</div>
                </div>
                <div class="col-4">
                    <div class="small text-muted">Lemak</div>
                    <div class="fw-bold text-danger mt-1"><?= number_format($lemakVal, 1) ?> g</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card gm-card-pad-lg h-100">
            <h5 class="fw-bold mb-1">Diagram Target Kalori Harian</h5>
            <p class="text-muted small mb-4">Kalori masuk vs sisa kuota dari target TDEE</p>

            <div class="gm-chart-wrap">
                <svg id="svgChartKalori" class="gm-chevron-svg" viewBox="-140 -140 280 280" role="img" aria-label="Diagram Target Kalori Harian"></svg>

                <?php if ($masukVal <= 0 && $tdeeVal <= 0): ?>
                    <div class="gm-chart-empty">
                        Lengkapi profil TDEE<br>&amp; input makanan
                    </div>

<!-- ------------------------ MASKOT DIAGRAM 2 -------------------------- -->
                <?php else: ?>
                    <?= view('dashboard/partials/mascot_chart', [
                        'mascotId'   => 'kalori',
                        'mascotAria' => 'Sentuh karakter maskot di Diagram Target Kalori Harian',
                    ]) ?>
                <?php endif; ?>
<!-- ------------------------ MASKOT DIAGRAM 2 -------------------------- -->

            </div>

            <div class="row text-center gm-chart-legend g-3">
                <div class="col-6">
                    <div class="small text-muted">Kalori Masuk</div>
                    <div class="fw-bold text-success mt-1"><?= number_format($masukVal, 0, ',', '.') ?> Kkal</div>
                </div>
                <div class="col-6">
                    <div class="small text-muted">Sisa Kuota (Grafik)</div>
                    <div class="fw-bold text-secondary mt-1"><?= number_format($sisaGrafik, 0, ',', '.') ?> Kkal</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="gmChartTooltip"
     class="gm-chart-tooltip"
     aria-hidden="true"
     <div id="gmChartTooltip"
     class="gm-chart-tooltip"
     aria-hidden="true"
     data-karbo="<?= (float) $karboVal ?>"
     data-protein="<?= (float) $proteinVal ?>"
     data-lemak="<?= (float) $lemakVal ?>"
     data-total-makro="<?= (float) $totalMakro ?>"
     data-masuk="<?= (float) $masukVal ?>"
     data-sisa-grafik="<?= (float) $sisaGrafik ?>"></div>

<script src="<?= base_url('assets/js/diagram_gizi.js') ?>?v=1.0"></script>