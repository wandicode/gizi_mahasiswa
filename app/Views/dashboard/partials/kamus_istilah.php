<button type="button"
        class="btn btn-outline-secondary rounded-circle d-inline-flex align-items-center justify-content-center fw-bold"
        style="width: 38px; height: 38px;"
        data-bs-toggle="modal"
        data-bs-target="#modalKamusIstilah"
        title="Penjelasan Istilah Gizi & Dashboard"
        aria-label="Penjelasan Istilah Gizi & Dashboard">
    ?
</button>

<div class="modal fade" id="modalKamusIstilah" tabindex="-1" aria-labelledby="modalKamusIstilahLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-0 pb-0">
                <div>
                    <span class="badge bg-success-subtle text-success rounded-pill mb-1">Panduan Istilah</span>
                    <h5 class="modal-title fw-bold" id="modalKamusIstilahLabel">Arti Istilah di Dashboard Gizi</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body pt-3">
                <p class="text-muted small mb-3">
                    Penjelasan singkat dan sederhana agar angka serta label di aplikasi lebih mudah dipahami sehari-hari:
                </p>

                <div class="list-group list-group-flush small">
                    <div class="list-group-item px-0 py-2">
                        <div class="fw-bold text-dark">Kkal (Kilokalori)</div>
                        <div class="text-secondary">
                            Satuan energi yang dalam kehidupan sehari-hari sering disebut saja sebagai "kalori" (1 Kkal setara dengan 1.000 kalori kecil). Makanan dan minuman memberikan asupan energi (Kkal), sedangkan metabolisme dan aktivitas harian menggunakan energi (Kkal).
                        </div>
                    </div>

                    <div class="list-group-item px-0 py-2">
                        <div class="fw-bold text-dark">TKPI (Tabel Komposisi Pangan Indonesia)</div>
                        <div class="text-secondary">
                            Acuan data kandungan gizi berbagai bahan makanan dan pangan di Indonesia (seperti kalori, karbohidrat, protein, dan lemak per takaran/berat tertentu) yang dipakai sebagai rujukan database makanan.
                        </div>
                    </div>

                    <div class="list-group-item px-0 py-2">
                        <div class="fw-bold text-dark">BMR (Basal Metabolic Rate)</div>
                        <div class="text-secondary">
                            Energi minimal yang dibutuhkan tubuh saat istirahat penuh (seharian rebahan tanpa aktivitas tambahan) hanya untuk bernapas, detak jantung, dan kerja organ vital.
                        </div>
                    </div>

                    <div class="list-group-item px-0 py-2">
                        <div class="fw-bold text-primary">Target Kalori Harian (TDEE)</div>
                        <div class="text-secondary">
                            <em>Total Daily Energy Expenditure</em> — perkiraan total kalori yang dibakar tubuh dalam sehari setelah menggabungkan BMR dengan aktivitas harian (kuliah, jalan, kerja, atau olahraga). Angka ini menjadi patokan target kalori harian Anda.
                        </div>
                    </div>

                    <div class="list-group-item px-0 py-2">
                        <div class="fw-bold text-success">Kalori Masuk Hari Ini</div>
                        <div class="text-secondary">
                            Jumlah total kalori (Kkal) dari seluruh makanan dan porsi yang sudah Anda catat pada hari ini.
                        </div>
                    </div>

                    <div class="list-group-item px-0 py-2">
                        <div class="fw-bold text-dark">Sisa Kuota Kalori</div>
                        <div class="text-secondary">
                            Selisih antara <strong>Target Kalori Harian (TDEE)</strong> dikurangi <strong>Kalori Masuk Hari Ini</strong>. Jika positif berarti masih ada kuota tersisa; jika minus berarti asupan hari ini sudah melewati target TDEE.
                        </div>
                    </div>

                    <div class="list-group-item px-0 py-2">
                        <div class="fw-bold text-warning-emphasis">Karbohidrat</div>
                        <div class="text-secondary">
                            Sumber energi utama tubuh untuk beraktivitas dan berpikir (misalnya pada nasi, roti, kentang, atau mi).
                        </div>
                    </div>

                    <div class="list-group-item px-0 py-2">
                        <div class="fw-bold text-info-emphasis">Protein</div>
                        <div class="text-secondary">
                            Zat gizi pembangun dan perbaikan jaringan tubuh, otot, enzim, serta daya tahan tubuh (misalnya pada telur, tempe, tahu, ikan, ayam, atau daging).
                        </div>
                    </div>

                    <div class="list-group-item px-0 py-2">
                        <div class="fw-bold text-danger">Lemak</div>
                        <div class="text-secondary">
                            Cadangan energi padat kalori yang juga membantu penyerapan vitamin tertentu dan fungsi hormon (misalnya pada minyak goreng, santan, kacang, atau kuning telur).
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-success rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>