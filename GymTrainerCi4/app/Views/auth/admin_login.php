<?= view('layouts/header') ?>

<style>
  body {
    background: linear-gradient(135deg, #1c1c1c, #333);
    color: #fff;
    font-family: 'Poppins', sans-serif;
    min-height: 100vh;
  }

  .card {
    background-color: #222;
    border: none;
    border-radius: 15px;
  }

  .card h3 {
    color: #ff3b3b;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
  }

  label {
    color: #ccc;
  }

  .form-control {
    background-color: #2a2a2a;
    border: 1px solid #444;
    color: #fff;
  }

  .form-control:focus {
    background-color: #2a2a2a;
    border-color: #ff3b3b;
    color: #fff;
    box-shadow: 0 0 0 0.2rem rgba(255, 59, 59, 0.25);
  }

  .btn-primary {
    background-color: #ff3b3b;
    border: none;
    font-weight: 600;
    transition: all 0.3s;
  }

  .btn-primary:hover {
    background-color: #e63232;
    transform: translateY(-2px);
  }

  .alert {
    background-color: #ff4d4d;
    color: #fff;
    border: none;
  }

  a {
    color: #ff3b3b;
    text-decoration: none;
  }

  a:hover {
    text-decoration: underline;
  }
</style>

<div class="row justify-content-center mt-5">
  <div class="col-md-5">
    <div class="card p-4 shadow-lg">
      <h3 class="mb-3 text-center">Admin Login</h3>

      <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger text-center">
          <?= session()->getFlashdata('error') ?>
        </div>
      <?php endif; ?>

      <form action="<?= site_url('login/attempt') ?>" method="post">
        <div class="mb-3">
          <label>Username</label>
          <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-3">
          <label>Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>

        <button class="btn btn-primary w-100">Login as Admin</button>
      </form>

      <p class="text-center mt-3">
        <a href="<?= site_url('login') ?>">Back to User Login</a>
      </p>
    </div>
  </div>
</div>

<?= view('layouts/footer') ?>
