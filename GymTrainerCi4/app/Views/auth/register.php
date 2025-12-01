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

  .btn-success {
    background-color: #ff3b3b;
    border: none;
    font-weight: 600;
    transition: all 0.3s;
  }

  .btn-success:hover {
    background-color: #e63232;
    transform: translateY(-2px);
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
      <h3 class="mb-3 text-center">User Registration</h3>

      <form action="<?= site_url('register/store') ?>" method="post">
        <div class="mb-3">
          <label>Full Name</label>
          <input class="form-control" name="fullname" required>
        </div>

        <div class="mb-3">
          <label>Username</label>
          <input class="form-control" name="username" required>
        </div>

        <div class="mb-3">
          <label>Email</label>
          <input class="form-control" name="email" type="email" required>
        </div>

        <div class="mb-3">
          <label>Password</label>
          <input class="form-control" name="password" type="password" required>
        </div>

        <button class="btn btn-success w-100">Register</button>
      </form>

      <p class="text-center mt-3 text-white">
        Already have an account? 
        <a href="<?= site_url('login') ?>">Login</a>
      </p>
    </div>
  </div>
</div>

<?= view('layouts/footer') ?>
