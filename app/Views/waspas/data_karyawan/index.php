<?= $this->extend('waspas/templates/dashboard'); ?>
<?= $this->section('page-content'); ?>

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3" style="color: #7a5b12;"><?= esc($title) ?></h1>
        <a href="<?= base_url('waspas/data_karyawan/tambah'); ?>" class="btn btn-primary">Tambah Nilai Evaluasi</a>
    </div>

    <!-- Flash Messages -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Form Pencarian -->
    <div class="mb-3 d-flex align-items-center justify-content-between">
        <div class="flex-grow-1 me-3" style="margin-right:1rem">
            <input type="text" id="searchInput" class="form-control" placeholder="Cari Nama Karyawan">
        </div>
        <i class="fas fa-search text-muted" style="margin-right:1rem"></i>
    </div>

    <!-- Tabel Nilai Evaluasi -->
    <div class="table-responsive">
        <table id="nilaiTable" class="table table-striped table-hover">
            <?php
            $fixedWidth = 5 + 20 + 8;

            $remaining = 100 - $fixedWidth;

            $cWidth = $jumlah_kriteria > 0
                ? round($remaining / $jumlah_kriteria, 2)
                : 0;
            ?>
            <thead class="">
                <tr>
                    <th style="width:5%;">No</th>
                    <th style="width:20%;">Nama Karyawan</th>

                    <?php for ($i = 1; $i <= $jumlah_kriteria; $i++): ?>
                        <th style="width:<?= $cWidth ?>%;">
                            <span
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="<?= esc($kriterias[$i - 1]['kriteria']) ?>"
                                class="d-inline-block">
                                C<sub><?= $i ?></sub>
                            </span>
                        </th>
                    <?php endfor; ?>

                    <th style="width:8%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($data_karyawan)): $no = 1; ?>
                    <?php foreach ($data_karyawan as $karyawan): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="nama-karyawan"><?= esc($karyawan['nama']) ?></td>
                            <?php foreach ($kriterias as $k):
                                $field = 'nilai_' . $k['id'];
                                $nilai = array_key_exists($field, $karyawan) ? $karyawan[$field] : '0';
                            ?>
                                <td><?= esc($nilai) ?></td>
                            <?php endforeach; ?>

                            <td>
                                <div class="d-flex flex-wrap" style="justify-content: space-between;">
                                    <a href="<?= base_url('waspas/data_karyawan/edit/' . esc($karyawan['id'])); ?>" class="btn btn-warning btn-sm d-flex align-items-center justify-content-center" style="width: 25px; height: 25px;">
                                        <i class="fas fa-pen" style="color: white;"></i>
                                    </a>
                                    <form action="<?= base_url('waspas/data_karyawan/delete/' . esc($karyawan['id'])); ?>" method="post">
                                        <?= csrf_field(); ?>
                                        <button type="submit" class="btn btn-danger btn-sm d-flex align-items-center justify-content-center" style="width: 25px; height: 25px;" onclick="return confirm('Apakah yakin ingin menghapus data?');">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="<?= 3 + count($kriterias) ?>" class="text-center text-muted">
                            Belum ada data karyawan.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Dependencies: jQuery, Bootstrap JS, DataTables JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const searchInput = document.getElementById("searchInput");
        const table = document.getElementById("nilaiTable");
        const rows = table.getElementsByTagName("tr");

        searchInput.addEventListener("keyup", function() {
            const searchText = searchInput.value.toLowerCase();
            for (let i = 1; i < rows.length; i++) { // Lewati header
                let rowData = rows[i].textContent.toLowerCase();
                rows[i].style.display = rowData.includes(searchText) ? "" : "none";
            }
        });
    });
</script>
<?= $this->endSection(); ?>