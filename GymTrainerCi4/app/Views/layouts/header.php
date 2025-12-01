<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<title>Gym Trainer booking</title>
<style>
    /* Gym Theme Colors & Effects */
    .navbar-dark .nav-link {
        transition: all 0.3s ease;
        letter-spacing: 0.5px;
    }

    .navbar-dark .nav-link:hover,
    .navbar-dark .nav-link.active {
        color: #ff3b3f !important;
        transform: scale(1.05);
    }

    .navbar-brand {
        font-weight: 800;
        letter-spacing: 1px;
    }

    .btn-danger {
        background: linear-gradient(90deg, #ff3b3f, #b30000);
        border: none;
        transition: 0.3s;
    }

    .btn-danger:hover {
        background: linear-gradient(90deg, #b30000, #ff3b3f);
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(255, 59, 63, 0.3);
    }
</style>

</head>
<body>

<!-- Navigation included in header -->
<!-- 🏋️‍♂️ GYM THEMED HEADER -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top py-3">
    <div class="container">
        <!-- Logo / Brand -->
        <a class="navbar-brand fw-bold text-uppercase text-danger" href="<?= site_url('/') ?>">
            <i class="bi bi-barbell me-2"></i> Gym Trainer<span class="text-white"> Booking</span>
        </a>

        <!-- Toggle for mobile -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation Links -->
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav align-items-center">
                <li class="nav-item mx-2">
                    <a class="nav-link fw-semibold text-uppercase text-white" href="#about">About</a>
                </li>
                <li class="nav-item mx-2">
                    <a class="nav-link fw-semibold text-uppercase text-white" href="#services">Services</a>
                </li>
                <li class="nav-item mx-2">
                    <a class="nav-link fw-semibold text-uppercase text-white" href="#promotions">Promotions</a>
                </li>
                <li class="nav-item mx-2">
                    <a class="nav-link fw-semibold text-uppercase text-white" href="#contact">Contact</a>
                </li>

                <!-- Login Button -->
                <li class="nav-item">
                    <button class="btn btn-danger btn-sm ms-2 px-3 rounded-pill fw-semibold" data-bs-toggle="modal" data-bs-target="#loginModal">
                        <i class="bi bi-person-circle me-1"></i> Login
                    </button>
                </li>
            </ul>
        </div>
    </div>
</nav>

