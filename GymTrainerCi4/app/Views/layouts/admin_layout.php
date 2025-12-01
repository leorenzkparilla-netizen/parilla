<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>GymCI4 Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
    body { min-height: 100vh; font-size: 0.9rem; }
    .sidebar { min-width: 220px; max-width: 220px; background-color: #212529; color: #fff; min-height: 100vh; }
    .sidebar .nav-link { color: #adb5bd; font-weight: 500; }
    .sidebar .nav-link.active { color: #fff; background-color: #0d6efd; border-radius: 0.25rem; }
    .sidebar .nav-link:hover { color: #fff; background-color: #343a40; border-radius: 0.25rem; }
    .sidebar .sidebar-header { font-size: 1.25rem; font-weight: 600; padding: 1rem 0; text-align: center; border-bottom: 1px solid #495057; }
    /* Optional: toast slide animation */
    .toast-slide { animation: slideDown 0.5s ease forwards; }
    @keyframes slideDown {
        0% { opacity: 0; transform: translateY(-50px); }
        100% { opacity: 1; transform: translateY(0); }
    }
</style>
</head>
<body>
<div class="d-flex">
    <!-- Sidebar -->
    <nav class="sidebar d-flex flex-column p-3">
        <div class="sidebar-header mb-3">GymCI4 Admin</div>
        <ul class="nav flex-column">
            <li class="nav-item mb-1">
                <a class="nav-link <?= uri_string() === 'admin' ? 'active' : '' ?>" href="<?= site_url('admin') ?>">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link <?= uri_string() === 'admin/trainers' ? 'active' : '' ?>" href="<?= site_url('admin/trainers') ?>">
                    <i class="bi bi-person-badge me-2"></i> Manage Trainers
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link <?= uri_string() === 'admin/workouts' ? 'active' : '' ?>" href="<?= site_url('admin/workouts') ?>">
                    <i class="bi bi-bar-chart-line me-2"></i> Manage Workouts
                </a>
            </li>
            <li class="nav-item mb-1">
                <a class="nav-link <?= uri_string() === 'admin/bookings' ? 'active' : '' ?>" href="<?= site_url('admin/bookings') ?>">
                    <i class="bi bi-calendar-check me-2"></i> Manage Bookings
                </a>
            </li>
            <li class="nav-item mt-auto">
                <a class="nav-link text-danger" href="<?= site_url('logout') ?>">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                </a>
            </li>
        </ul>
    </nav>

    <!-- Main content -->
    <main class="p-4 flex-fill">
        <?= $this->renderSection('content') ?>
    </main>
</div>

<!-- Toast container (top-center) -->
<div id="toastContainer" class="position-fixed top-0 start-50 translate-middle-x mt-3" style="z-index:1080;"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function showToast(message, type = 'success') {
    const toastContainer = document.getElementById('toastContainer');
    const toastEl = document.createElement('div');
    toastEl.className = `toast align-items-center text-bg-${type} border-0 mb-2 toast-slide`;
    toastEl.setAttribute('role', 'alert');
    toastEl.setAttribute('aria-live', 'assertive');
    toastEl.setAttribute('aria-atomic', 'true');
    toastEl.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">${message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;
    toastContainer.appendChild(toastEl);
    const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
    toast.show();
    toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
}

// Flashdata messages from PHP
<?php if(session()->getFlashdata('success')): ?>
document.addEventListener('DOMContentLoaded', () => {
    showToast("<?= session()->getFlashdata('success') ?>", 'success');
});
<?php endif; ?>
<?php if(session()->getFlashdata('error')): ?>
document.addEventListener('DOMContentLoaded', () => {
    showToast("<?= session()->getFlashdata('error') ?>", 'danger');
});
<?php endif; ?>
</script>
</body>
</html>
