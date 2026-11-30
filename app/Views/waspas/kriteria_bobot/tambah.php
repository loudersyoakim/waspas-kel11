<?= $this->extend('waspas/templates/dashboard'); ?>
<?= $this->section('page-content'); ?>

<div class="container-fluid">
    <h1 class="h3" style="color: #7a5b12;">Tambah Kriteria</h1>

    <!-- Flash Message -->
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
    <?php if (session()->has('errors')) : ?>
        <div class="alert alert-danger">
            <ul>
                <?php foreach (session('errors') as $error) : ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('waspas/kriteria_bobot/simpan') ?>" method="post">
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="kriteria">Kriteria</label>
            <input type="text" name="kriteria" id="kriteria" class="form-control"
                placeholder="Masukkan nama kriteria" required>
        </div>

        <div class="form-group">
            <label for="atribut">Atribut Kriteria</label>
            <br>
            <small><span class="text-danger">*</span> Pilih tipe atribut: <strong>Benefit</strong> berarti semakin besar nilai semakin baik, <strong>Cost</strong> berarti semakin kecil nilai semakin baik.</small>
            <select name="atribut" id="atribut" class="form-control" required>
                <option value="">-- Pilih Atribut --</option>
                <option value="benefit">Benefit</option>
                <option value="cost">Cost</option>
            </select>
        </div>

        <div class="form-group">
            <label for="bobot_kriteria">Bobot Kriteria</label>
            <br>
            <small><span class="text-danger">*</span> Masukkan nilai bobot dari 0 (tidak penting) sampai 10 (sangat penting) sesuai pengaruh kriteria dalam penilaian.</small>

            <input type="number" name="bobot_kriteria" id="bobot_kriteria" class="form-control"
                placeholder="Bobot kriteria dalam rentang 0-10" required>
        </div>

        <button type="submit" class="btn btn-primary" style="width:7rem">Tambah</button>
        <a href="<?= base_url('waspas/kriteria_bobot') ?>" class="btn btn-warning" style="width:7rem">Kembali</a>
    </form>
</div>

<?= $this->endSection(); ?>