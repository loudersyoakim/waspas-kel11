<?= $this->extend('waspas/templates/dashboard') ?>
<?= $this->section('page-content') ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3" style="color: #7a5b12;"><?= esc($title) ?></h1>
    </div>

    <!-- Nilai Pref. WASPAS (Q) -->
    <div class="tab-pane fade show active" id="nilai-pref-waspas" role="tabpanel" aria-labelledby="nilai-pref-waspas-tab">
        <p class="mt-2">Hasil Preferensi WASPAS (Q), diurutkan dari tertinggi:
        </p>

        <?php
        // Urutkan data_karyawan berdasarkan Q descending
        usort($data_karyawan, function ($a, $b) {
            return $b['Q'] <=> $a['Q'];
        });
        ?>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th style="width:5%">No</th>
                        <th style="width:50%">Nama Karyawan</th>
                        <th style="width:45%">Q</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; ?>
                    <?php foreach ($data_karyawan as $dk): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= esc($dk['nama']) ?></td>
                            <td><?= number_format($dk['Q'], 4) ?></td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>