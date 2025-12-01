<!-- app/Views/layouts/user_layout.php -->
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GymCI4 - User</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">


    <!-- Custom Styles -->
    <style>
        body {
            background-color: #f4f4f4;
            color: #212529;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Navbar Styles */
        .navbar {
            background: linear-gradient(90deg, #FF416C, #FF4B2B); /* Gym gradient theme */
            box-shadow: 0 4px 6px rgba(0,0,0,0.2);
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.6rem;
            color: #fff !important;
        }
        .nav-link {
            color: #fff !important;
            font-weight: 500;
        }
        .nav-link:hover {
            color: #ffe5e0 !important;
        }
        .btn-outline-danger {
            border-color: #fff;
            color: #fff;
        }
        .btn-outline-danger:hover {
            background-color: #fff;
            color: #FF4B2B;
            border-color: #fff;
        }

        /* Footer Styles */
        footer {
            background-color: #222;
            color: #fff;
            padding: 1.5rem 0;
            margin-top: 3rem;
        }
        footer a {
            color: #FF4B2B;
            text-decoration: none;
        }
        footer a:hover {
            text-decoration: underline;
        }

        /* Container */
        .container {
            max-width: 1200px;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="<?= site_url('/user/home') ?>">Gym Trainer</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav align-items-center">
                <li class="nav-item me-3">
                    <a class="nav-link active" aria-current="page" href="<?= site_url('/user/home') ?>">Home</a>
                </li>
                <li class="nav-item">
    <a class="nav-link" href="<?= site_url('user/my-bookings') ?>">My Bookings</a>
</li>

                <li class="nav-item me-3">
                    <span class="nav-link disabled">Hello, <strong><?= esc(session()->get('fullname')) ?></strong></span>
                </li>
                <li class="nav-item">
                    <a class="btn btn-outline-danger btn-sm" href="<?= site_url('/logout') ?>">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Main Content -->
<main class="py-4">
    <div class="container">
        <?= $this->renderSection('content') ?>
    </div>
</main>



<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
