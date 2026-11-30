<?= $this->extend('waspas/templates/dashboard'); ?>
<?= $this->section('page-content'); ?>

<div class="container-fluid">
    <h1 class="h3" style="color: #7a5b12;">Edit Nilai Evaluasi Karyawan</h1>

    <!-- Flash Messages -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
    <?php if (session()->has('errors')): ?>
        <div class="alert alert-danger">
            <ul>
                <?php foreach (session('errors') as $err): ?>
                    <li><?= esc($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('waspas/data_karyawan/update/' . $karyawan['id']) ?>" method="post">
        <?= csrf_field() ?>

        <div class="mb-3">
            <label for="nama" class="form-label">Nama Karyawan</label>
            <input
                type="text"
                id="nama"
                name="nama"
                class="form-control"
                placeholder="Masukkan nama karyawan"
                value="<?= old('nama', esc($karyawan['nama'])) ?>"
                required>
        </div>
        <br>

        <?php if (! empty($kriterias)): ?>
            <?php foreach ($kriterias as $k):
                // ambil nilai lama atau default 0
                $field = 'nilai_' . $k['id'];
                $val   = old($field, isset($nilaiAll[$k['id']]) ? $nilaiAll[$k['id']] : 0);
            ?>
                <div class="mb-3">
                    <label for="<?= $field ?>" class="form-label">
                        <?= esc($k['kriteria']) ?>
                        <small class="text-muted">(C<sub><?= $k['id'] ?></sub>)</small>
                    </label>
                    <input
                        type="number"
                        step="0.01"
                        min="0"
                        name="<?= $field ?>"
                        id="<?= $field ?>"
                        class="form-control"
                        placeholder="Nilai untuk <?= esc($k['kriteria']) ?>"
                        value="<?= esc($val) ?>">
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
        <br>
        <button type="submit" class="btn btn-primary" style="width:7rem">Update</button>
        <a href="<?= base_url('waspas/data_karyawan') ?>" class="btn btn-warning" style="width:7rem">Kembali</a>
    </form>
</div>

<?= $this->endSection(); ?>