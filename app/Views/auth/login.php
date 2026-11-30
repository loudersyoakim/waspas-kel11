<?= $this->extend('auth/templates/index'); ?>
<?= $this->section('content'); ?>

<div class="container d-flex justify-content-center align-items-center min-vh-100">
  <div class="col-md-6 col-lg-4">
    <div class="card o-hidden border-0 shadow-lg">
      <div class="card-body p-4">
        <div class="text-center mb-4">
          <h2 class="h4 text-gray-900" style="padding-top: 1rem;">LOGIN</h2>
        </div>

        <?php if (session('error')): ?>
          <div class="alert alert-danger"><?= esc(session('error')) ?></div>
        <?php endif ?>
        <?php if (session('success')): ?>
          <div class="alert alert-success"><?= esc(session('success')) ?></div>
        <?php endif ?>
        <?php if (is_array(session('errors'))): ?>
          <div class="alert alert-danger">
            <?php foreach (session('errors') as $err): ?>
              <div><?= esc($err) ?></div>
            <?php endforeach ?>
          </div>
        <?php endif ?>

        <form action="<?= site_url('auth/login') ?>" method="post" class="user">
          <?= csrf_field() ?>

            <div class="form-group">
              <input type="text" class="form-control form-control-user <?php if (session('errors.login')): ?>is-invalid<?php endif ?>" name="login" placeholder="Username" required>
              <div class="invalid-feedback"><?= session('errors.login') ?></div>
            </div>

          <div class="form-group input-group-eye">
            <input type="password" id="password" name="password" class="form-control form-control-user <?php if (session('errors.password')): ?>is-invalid<?php endif ?>" placeholder="Password" required>
            <i class="bi bi-eye pw-eye" id="togglePassword"></i>
            <div class="invalid-feedback"><?= session('errors.password') ?></div>
          </div>

          <div class="form-group captcha-container d-flex align-items-center gap-2">
            <img src="<?= $captcha_image ?>" alt="Captcha">
            <input type="text" name="captcha_answer" class="form-control form-control-user <?php if (session('errors.captcha_answer')): ?>is-invalid<?php endif ?>" placeholder="Jawaban" required>
            <div class="invalid-feedback"><?= session('errors.captcha_answer') ?></div>
          </div>

          <button type="submit" class="btn btn-user btn-block mt-3" style="background-color: var(--color-madani);">Masuk</button>
        </form>
        <hr>
        <div class="text-center">
          <a class="small" style="color: black;" href="https://wa.me/085260269861" target="_blank">Hubungi admin?</a>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  document.getElementById('togglePassword').addEventListener('click', function() {
    const pwd = document.getElementById('password');
    const icon = this;
    if (pwd.type === 'password') {
      pwd.type = 'text';
      icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
      pwd.type = 'password';
      icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
  });
</script>

<?= $this->endSection(); ?>