<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow" style="z-index:1">
  <!-- Sidebar Toggle (Topbar) -->
  <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
    <i class="fa fa-bars"></i>
  </button>
  <div
    class="d-none d-sm-inline-block form-inline mr-auto ml-md-6 my-2 my-md-0">
    <div class="input-group">   
    </div>
  </div>
  <!-- Nav Item - User Information -->
  <ul class="navbar-nav ml-auto"> <!-- Menambahkan ml-auto di sini -->
    <li class="nav-item dropdown no-arrow">

      <a class="dropdown-item" href="<?= base_url('auth/logout'); ?>" data-toggle="modal" data-target="#logoutModal" style="padding-right:1rem">
          Logout 
                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 "></i>

        </a>
    </li>
  </ul>
</nav>