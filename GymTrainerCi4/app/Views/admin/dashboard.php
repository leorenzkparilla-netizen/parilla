<?= $this->extend('layouts/admin_layout') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>

    <div class="d-flex align-items-center">
        <!-- System Status Badge -->
        <span id="systemStatusBadge" class="badge <?= $systemStatus === 'online' ? 'bg-success' : 'bg-danger' ?> me-3">
            <i class="bi <?= $systemStatus === 'online' ? 'bi-wifi' : 'bi-cone-striped' ?> me-1"></i>
            <?= ucfirst($systemStatus) === 'Online' ? 'System Online' : 'Maintenance Mode' ?>
        </span>

        <!-- iPhone Style Toggle Switch -->
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="maintenanceSwitch"
                <?= $systemStatus === 'maintenance' ? 'checked' : '' ?>>
            <label class="form-check-label" for="maintenanceSwitch">
                <span id="toggleLabel">
                    <?= $systemStatus === 'maintenance' ? 'Switch to Online' : 'Switch to Maintenance' ?>
                </span>
            </label>
        </div>
    </div>
</div>

<!-- Dashboard Cards -->
<div class="row g-3">
    <div class="col-md-3">
        <div class="card text-white bg-primary h-100 p-3">
            <div class="card-body">
                <h5 class="card-title">Users</h5>
                <p class="card-text fs-4"><?= $users ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success h-100 p-3">
            <div class="card-body">
                <h5 class="card-title">Trainers</h5>
                <p class="card-text fs-4"><?= $trainers ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning h-100 p-3">
            <div class="card-body">
                <h5 class="card-title">Workouts</h5>
                <p class="card-text fs-4"><?= $workouts ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-danger h-100 p-3">
            <div class="card-body">
                <h5 class="card-title">Bookings</h5>
                <p class="card-text fs-4"><?= $bookings ?></p>
            </div>
        </div>
    </div>
</div>

<!-- =======================
     Recent Network Activity Log
======================= -->
<div class="card mt-4 shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-activity me-2"></i> Recent Network Activity</h5>
        <a href="<?= site_url('admin/clear-logs') ?>" 
           class="btn btn-sm btn-outline-danger"
           onclick="return confirm('Are you sure you want to clear all logs?')">
           <i class="bi bi-trash me-1"></i> Clear Logs
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>User</th>
                        <th>IP Address</th>
                        <th>MAC Address</th>
                        <th>Action</th>
                        <th>Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($logs)): ?>
                        <?php foreach ($logs as $index => $log): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= $log['user_name'] ?? 'System' ?></td>
                                <td><?= esc($log['ip_address']) ?></td>
                                <td><?= esc($log['mac_address']) ?></td>
                                <td><?= esc($log['action']) ?></td>
                                <td><?= date('M d, Y h:i A', strtotime($log['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">No network activity recorded.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- iPhone Style Notification Toast -->
<div id="iphoneToast" class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1055;">
    <div id="toastMessage" class="toast align-items-center text-white bg-dark border-0" role="alert" aria-live="assertive"
        aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body"></div>
        </div>
    </div>
</div>

<!-- Script for Toggle & Notification -->
<script>
document.getElementById('maintenanceSwitch').addEventListener('change', function() {
    const checked = this.checked;
    const label = document.getElementById('toggleLabel');
    const badge = document.getElementById('systemStatusBadge');
    const icon = badge.querySelector('i');

    fetch('<?= site_url('admin/toggle-system') ?>', { method: 'GET' })
        .then(response => response.json())
        .then(data => {
            // Update badge and label dynamically
            if (data.status === 'maintenance') {
                badge.className = 'badge bg-danger me-3';
                icon.className = 'bi bi-cone-striped me-1';
                badge.innerHTML = '<i class="bi bi-cone-striped me-1"></i> Maintenance Mode';
                label.textContent = 'Switch to Online';
                showToast('🔴 System is now in Maintenance Mode');
            } else {
                badge.className = 'badge bg-success me-3';
                icon.className = 'bi bi-wifi me-1';
                badge.innerHTML = '<i class="bi bi-wifi me-1"></i> System Online';
                label.textContent = 'Switch to Maintenance';
                showToast('🟢 System is now Online');
            }
        })
        .catch(() => showToast('⚠️ Something went wrong. Try again.'));
});

function showToast(message) {
    const toastElement = document.getElementById('toastMessage');
    const toastBody = toastElement.querySelector('.toast-body');
    toastBody.textContent = message;

    const toast = new bootstrap.Toast(toastElement);
    toast.show();
}
</script>

<style>
/* iPhone Toggle Look */
.form-check-input {
    width: 60px;
    height: 30px;
    background-color: #ccc;
    border-radius: 15px;
    border: none;
    transition: all 0.3s ease;
    cursor: pointer;
}
.form-check-input:checked {
    background-color: #28a745;
}
.form-check-input:focus {
    box-shadow: none;
}

/* Toast Animation */
.toast {
    border-radius: 15px;
    font-size: 1rem;
    padding: 0.75rem 1.25rem;
    animation: fadeInOut 4s ease forwards;
}
@keyframes fadeInOut {
    0% {opacity: 0; transform: translateY(20px);}
    10%, 90% {opacity: 1; transform: translateY(0);}
    100% {opacity: 0; transform: translateY(20px);}
}
</style>

<?= $this->endSection() ?>
