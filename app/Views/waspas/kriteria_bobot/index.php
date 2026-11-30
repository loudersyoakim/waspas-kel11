<?= $this->extend('waspas/templates/dashboard'); ?>

<?= $this->section('page-content'); ?>

<!-- Custom CSS untuk menghilangkan efek fokus pada button filter -->
<style>
    .btn-filter-role:focus,
    .btn-filter-role:active {
        background: none !important;
        border: none !important;
        box-shadow: none !important;
        outline: none !important;
    }

    /* Hilangkan caret default pada dropdown button */
    #filterRoleButton::after {
        display: none;
    }
</style>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3" style="color: #7a5b12;"><?= esc($title) ?></h1> <a href="<?= base_url('waspas/kriteria_bobot/tambah'); ?>" class="btn btn-primary">Tambah Kriteria</a>
    </div>

    <!-- Tampilkan Flash Message -->
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <!-- TABEL -->
    <?php $no = 1; ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table" style="color: black; background-color:#2222">
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 55%;">Kriteria</th>
                    <th style="width: 16%;">Bobot Kriteria</th>
                    <th style="width: 16%;">Atribut Kriteria</th>
                    <th style="width: 8%;">Aksi</th>
                </tr>
            </thead>
            <tbody class="table-group-divider" style="color: black;">
                <?php if (!empty($kriteria)) : ?>
                    <?php foreach ($kriteria as $row) : ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td class="text-break"><?= esc($row['kriteria']); ?></td>
                            <td class="text-break"><?= esc($row['bobot_kriteria']); ?></td>
                            <td class="text-break"><?= esc($row['atribut']); ?></td>
                            <td>
                                <div class="d-flex flex-wrap" style="justify-content: space-between;">
                                    <a href="<?= base_url('waspas/kriteria_bobot/edit/' . esc($row['id'])); ?>" class="btn btn-warning btn-sm d-flex align-items-center justify-content-center" style="width: 25px; height: 25px;">
                                        <i class="fas fa-pen" style="color: white;"></i>
                                    </a>
                                    <form action="<?= base_url('waspas/kriteria_bobot/delete/' . esc($row['id'])); ?>" method="post">
                                        <?= csrf_field(); ?>
                                        <button type="submit" class="btn btn-danger btn-sm d-flex align-items-center justify-content-center" style="width: 25px; height: 25px;" onclick="return confirm('Apakah Anda yakin ingin menghapus kriteria?');">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="11" class="text-center">Tidak ada data ditemukan</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<!-- Pastikan jQuery dan Bootstrap JS telah dimuat -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    $(document).ready(function() {
        // Fitur pencarian: filter baris tabel berdasarkan
        $("#searchInput").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $("table tbody tr").each(function() {
                var username = $(this).find("td:nth-child(2)").text().toLowerCase();
                var email = $(this).find("td:nth-child(3)").text().toLowerCase();
                var fullname = $(this).find("td:nth-child(4)").text().toLowerCase();

                if (username.includes(value) || email.includes(value) || fullname.includes(value)) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });

    });
</script>

<?= $this->endSection(); ?>