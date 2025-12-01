<?= $this->extend('layouts/user_layout') ?>
<?= $this->section('content') ?>

<style>
    body {
        background-color: #f4f6fa;
    }

    .card {
        border-radius: 12px;
        overflow: hidden;
        transition: 0.2s;
    }

    .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .icon-btn {
        font-size: 1.2rem;
        cursor: pointer;
        transition: 0.2s;
    }

    .icon-btn:hover {
        transform: scale(1.2);
    }

    .text-danger {
        color: #dc3545 !important;
    }

    .text-primary {
        color: #0d6efd !important;
    }

    /* Align icons with created at */
    .icon-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        justify-content: center;
    }

    /* Modal content layout */
    .booking-modal-content {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
    }

    .booking-modal-content img {
        width: 280px;
        height: 220px;
        object-fit: cover;
        border-radius: 10px;
        box-shadow: 0 3px 8px rgba(0,0,0,0.2);
    }

    .booking-details {
        flex: 1;
    }

    .booking-details p {
        margin-bottom: 8px;
    }
</style>

<div class="container py-5">
    
    <div class="container py-5">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php elseif (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items mb-4 ">
        <h3 class="text-dark fw-bold mb-0" >My Bookings</h3>
        <a href="<?= site_url('user/bookings') ?>" class="btn btn-outline-danger btn-sm">
            <i class="bi bi-arrow-clockwise"></i> Refresh
        </a>
    </div>

    <?php if (empty($bookings)): ?>
        <p class="text-center text-muted">You have no bookings yet.</p>
    <?php else: ?>
        <div class="row row-cols-1 g-4">
            <?php foreach ($bookings as $b): ?>
                <div class="col">
                    <div class="card shadow-sm border-0">
                        <div class="row g-0 align-items-center">

                            <!-- Workout Image -->
                            <div class="col-md-3">
                                <img src="<?= !empty($b['workout']['image']) 
                                    ? base_url('uploads/workouts/'.$b['workout']['image']) 
                                    : 'https://source.unsplash.com/300x200/?fitness,'.urlencode($b['workout']['title']) ?>" 
                                    class="img-fluid" style="height:100%; object-fit:cover;" 
                                    alt="<?= esc($b['workout']['title']) ?>">
                            </div>

                            <!-- Booking Details -->
                            <div class="col-md-7 px-3 py-2">
                                <h5 class="fw-bold text-danger mb-1"><?= esc($b['workout']['title']) ?></h5>
                                <p class="mb-1 text-success fw-semibold">
                                    ₱<?= number_format($b['workout']['price'], 2) ?> | <?= $b['workout']['duration_minutes'] ?> min
                                </p>
                                <p class="mb-1"><strong>Trainer:</strong> <?= esc($b['trainer']['fullname']) ?></p>
                                <p class="mb-1"><strong>Date:</strong> <?= date('F d, Y', strtotime($b['start_time'])) ?></p>
                                <p class="mb-0">
                                    <strong>Status:</strong> 
                                    <span class="badge <?= $b['status']=='pending'?'bg-warning':($b['status']=='confirmed'?'bg-success':'bg-secondary') ?>">
                                        <?= ucfirst($b['status']) ?>
                                    </span>
                                </p>
                            </div>

                            <!-- Created At + Icons -->
                            <div class="col-md-2 text-center">
                                <p class="text-muted mb-2 small"><?= date('M d, Y', strtotime($b['created_at'])) ?></p>
                                <div class="icon-container">
                                    <a href="#" class="view-booking icon-btn" 
                                        data-booking='<?= json_encode([
                                            'workout' => [
                                                'title'=>$b['workout']['title'],
                                                'description'=>$b['workout']['description'],
                                                'price'=>$b['workout']['price'],
                                                'duration_minutes'=>$b['workout']['duration_minutes'],
                                                'image'=>$b['workout']['image']
                                            ],
                                            'trainer' => ['fullname'=>$b['trainer']['fullname']],
                                            'start_time'=>$b['start_time'],
                                            'end_time'=>$b['end_time'],
                                            'status'=>$b['status'],
                                            'created_at'=>$b['created_at']
                                        ]) ?>'>
                                        <i class="bi bi-eye text-primary" title="View Details"></i>
                                    </a>
                                    <a href="#" class="delete-booking icon-btn" data-id="<?= $b['id'] ?>" title="Delete Booking">
                                        <i class="bi bi-trash text-danger"></i>
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Booking View Modal -->
<div class="modal fade" id="bookingViewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-radius:12px; overflow:hidden;">
            <div class="modal-header" style="background-color:#FF4B2B; color:#fff;">
                <h5 class="modal-title">Booking Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="bookingViewContent"></div>
        </div>
    </div>
</div>

<!-- Delete Panel -->
<div id="overlay" style="position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.4);display:none;z-index:1049;"></div>

<div id="deleteBookingPanel" style="position:fixed; top:0; right:-400px; width:350px; height:100%; background:#fff; box-shadow:-2px 0 10px rgba(0,0,0,0.3); transition:0.3s; z-index:1050; padding:20px;">
    <h5 class="fw-bold text-danger mb-3">Delete Booking</h5>
    <p>Are you sure you want to delete this booking? This action cannot be undone.</p>
    <div class="d-flex justify-content-end mt-4">
        <button class="btn btn-secondary me-2" id="cancelDelete">Cancel</button>
        <button class="btn btn-danger" id="confirmDelete">Delete</button>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let bookingToDelete = null;
    const overlay = document.getElementById('overlay');
    const panel = document.getElementById('deleteBookingPanel');
    const cancelBtn = document.getElementById('cancelDelete');
    const confirmBtn = document.getElementById('confirmDelete');

    // View Booking Modal
    document.querySelectorAll('.view-booking').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const booking = JSON.parse(this.getAttribute('data-booking'));
            const imageUrl = booking.workout.image 
                ? `<?= base_url('uploads/workouts/') ?>${booking.workout.image}`
                : `https://source.unsplash.com/400x300/?fitness,${encodeURIComponent(booking.workout.title)}`;

            const content = `
                <div class="booking-modal-content">
                    <img src="${imageUrl}" alt="${booking.workout.title}">
                    <div class="booking-details">
                        <h5 class="text-danger fw-bold mb-3">${booking.workout.title}</h5>
                        <p><strong>Description:</strong> ${booking.workout.description}</p>
                        <p><strong>Price:</strong> ₱${parseFloat(booking.workout.price).toFixed(2)}</p>
                        <p><strong>Duration:</strong> ${booking.workout.duration_minutes} min</p>
                        <p><strong>Trainer:</strong> ${booking.trainer.fullname}</p>
                        <p><strong>Start:</strong> ${new Date(booking.start_time).toLocaleString()}</p>
                        <p><strong>End:</strong> ${new Date(booking.end_time).toLocaleString()}</p>
                        <p><strong>Status:</strong> ${booking.status}</p>
                        <p><strong>Created At:</strong> ${new Date(booking.created_at).toLocaleString()}</p>
                    </div>
                </div>`;
            document.getElementById('bookingViewContent').innerHTML = content;
            new bootstrap.Modal(document.getElementById('bookingViewModal')).show();
        });
    });

    // Delete Panel
    document.querySelectorAll('.delete-booking').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            bookingToDelete = this.getAttribute('data-id');
            panel.style.right = '0';
            overlay.style.display = 'block';
        });
    });

    cancelBtn.addEventListener('click', closePanel);
    overlay.addEventListener('click', closePanel);

    function closePanel() {
        panel.style.right = '-400px';
        overlay.style.display = 'none';
        bookingToDelete = null;
    }

    confirmBtn.addEventListener('click', function() {
        if (bookingToDelete) {
            fetch(`<?= site_url('user/deleteBooking') ?>/${bookingToDelete}`, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    closePanel();
                    setTimeout(() => location.reload(), 400);
                } else {
                    alert('Failed to delete booking.');
                }
            })
            .catch(() => alert('Error deleting booking.'));
        }
    });
});
// Auto-hide flash message
setTimeout(() => {
    const alert = document.querySelector('.alert');
    if (alert) {
        const bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
    }
}, 3000);

</script>

<?= $this->endSection() ?>
