<?= $this->extend('waspas/templates/dashboard'); ?>

<?= $this->section('page-content'); ?>
<div class="container-fluid" style="padding-left: 2rem;">

  <div class="row">
    <div class="col-lg-7">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3" style="color:#7a5b12;">Sistem Pendukung Keputusan Evaluasi Kinerja Pegawai Hotel Madani Berbasis Web Menggunakan Metode WASPAS (Weighted Aggregated Sum Product Assessment)</h1>
      </div>
      <hr style="margin-left: -5rem; border: none; height: 2px; background: #7a5b12;">

      <h4 class="mb-2">Kelompok 11</h4>
      <ul style="list-style: none; padding-left: 0;">
        <li style="display: flex; justify-content: space-between; max-width: 350px;">
          <span>JOEL ARIE PUTRANTA GINTING</span>
          <span>4223250013</span>
        </li>
        <li style="display: flex; justify-content: space-between; max-width: 350px;">
          <span>LOUDERS YOAKIM TELAUMBANUA</span>
          <span>4223250023</span>
        </li>
        <li style="display: flex; justify-content: space-between; max-width: 350px;">
          <span>RENDY ZIKRIANSYAH F.S.</span>
          <span>4223250030</span>
        </li>
      </ul>

      <!-- Penjelasan -->
      <p class="mt-4" style="text-align: justify;">
        Sistem ini dibuat dengan tujuan untuk mendukung proses pengambilan keputusan dalam mengevaluasi kinerja karyawan di Hotel Madani. Sistem ini terdiri dari beberapa menu, yang meliputi Kriteria dan Bobot, Data Karyawan, Metode WASPAS serta Hasil Keputusan. <br>
        Data yang digunakan berasal langsung dari Hotel Madani, dan sistem ini dirancang untuk memberikan objektivitas dalam proses evaluasi karyawan melalui metode SPK berbasis <strong>WASPAS</strong>.
      </p>
    </div>

    <!-- Gambar di sebelah kanan -->
    <div class="col-lg-5 d-flex justify-content-center align-items-center position-relative">
      <div style="
        position: absolute;
        right:-30vh;
        top: 50%;
        transform: translateY(-50%);
        padding: 5px;
        border-radius: 50%;
        background: linear-gradient(146deg, rgba(122, 91, 18, 1) 10%, rgba(255, 255, 255, 1) 45%, rgba(213, 171, 45, 1) 90%);
    ">
        <!-- Inner image bulat -->
        <div class="rounded-circle overflow-hidden"
          style="width: 90vh; height: 90vh; background-color: white;">
          <img src="<?= base_url('image/madani.jpg'); ?>" alt="Madani Hotel"
            style="width: 100%; height: 100%; object-fit: cover;">
        </div>
      </div>
    </div>
  </div>
</div>


<?= $this->endSection(); ?>