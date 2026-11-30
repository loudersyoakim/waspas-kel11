<style>
  /* Font weight bold for all links */
  #accordionSidebar .nav-item .nav-link,
  #accordionSidebar .nav-item .nav-link span {
    font-weight: bold !important;
  }

  /* Sidebar gradient */
  .sidebar-madani {
    background: linear-gradient(130deg,
      rgba(122, 91, 18, 1) 15%,
      rgba(213, 171, 45, 1) 100%
    );
  }

  /* Highlight sidebar link yang aktif */
  .sidebar-madani .nav-item.active .nav-link,
  .sidebar-madani .nav-link.active {
    background: linear-gradient(
    146deg,
    rgba(122, 91, 18, 0.2) 10%,
    rgba(255, 255, 255, 0.2) 80%,
    rgba(255, 255, 255, 0.2) 100%
  );
    background-color: ;
  }

  .sidebar-madani .nav-item.active .nav-link i,
  .sidebar-madani .nav-link.active i,
  .sidebar-madani .nav-item.active .nav-link span,
  .sidebar-madani .nav-link.active span {
    color: #ffffff !important;
  }
</style>

<?php
  // Ambil segment pertama setelah base_url, misal: 'beranda', 'kriteria_bobot', dll.
  $segment = service('uri')->getSegment(2);
  // Jika route-nya hanya satu segmen, ubah getSegment(2) ke getSegment(1) sesuai routing Anda
?>

<ul class="navbar-nav sidebar-madani sidebar sidebar-dark accordion d-flex flex-column" id="accordionSidebar">
  <!-- Sidebar - Brand -->
  <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= base_url('waspas/beranda'); ?>">
    <div class="sidebar-brand-icon">
      <img src="<?= base_url('image/logo.png'); ?>" alt="logo" style="width:4rem">
    </div>
    <div class="sidebar-brand-text mx-3" style="text-align:left">
      WASPAS <br>KELOMPOK 11
    </div>
  </a>

  <!-- Nav Items -->
  <li class="nav-item <?= ($segment === 'beranda') ? 'active' : '' ?>" style="padding-top:1rem">
    <a class="nav-link <?= ($segment === 'beranda') ? 'active' : '' ?>"
       href="<?= base_url('waspas/beranda'); ?>">
      <i class="fas fa-fw fa-tachometer-alt"></i>
      <span>Beranda</span>
    </a>
  </li>

  <li class="nav-item <?= ($segment === 'kriteria_bobot') ? 'active' : '' ?>">
    <a class="nav-link <?= ($segment === 'kriteria_bobot') ? 'active' : '' ?>"
       href="<?= base_url('waspas/kriteria_bobot'); ?>">
      <i class="fas fa-scale-unbalanced-flip"></i>
      <span>Kriteria dan Bobot</span>
    </a>
  </li>

  <li class="nav-item <?= ($segment === 'data_karyawan') ? 'active' : '' ?>">
    <a class="nav-link <?= ($segment === 'data_karyawan') ? 'active' : '' ?>"
       href="<?= base_url('waspas/data_karyawan'); ?>">
      <i class="fa-regular fa-address-book"></i>
      <span>Data Karyawan</span>
    </a>
  </li>

  <li class="nav-item <?= ($segment === 'metode_waspas') ? 'active' : '' ?>">
    <a class="nav-link <?= ($segment === 'metode_waspas') ? 'active' : '' ?>"
       href="<?= base_url('waspas/metode_waspas'); ?>">
      <i class="fa-solid fa-microchip"></i>
      <span>Metode WASPAS</span>
    </a>
  </li>

  <li class="nav-item <?= ($segment === 'hasil_keputusan') ? 'active' : '' ?>">
    <a class="nav-link <?= ($segment === 'hasil_keputusan') ? 'active' : '' ?>"
       href="<?= base_url('waspas/hasil_keputusan'); ?>">
      <i class="fa-solid fa-square-poll-horizontal"></i>
      <span>Hasil Keputusan</span>
    </a>
  </li>

  <!-- Divider -->
  <hr class="sidebar-divider">

  <!-- Spacer untuk dorong logout ke bawah -->
  <div class="flex-grow-1"></div>

  <!-- Nav Item - Logout -->
  <li class="nav-item">
    <a class="nav-link" href="<?= base_url('auth/logout'); ?>" data-toggle="modal" data-target="#logoutModal">
      <i class="fas fa-sign-out-alt"></i>
      <span>Logout</span>
    </a>
  </li>

  <!-- Sidebar Toggle -->
  <li class="nav-item d-flex justify-content-center">
    <div class="text-center d-none d-md-inline">
      <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
  </li>
</ul>
