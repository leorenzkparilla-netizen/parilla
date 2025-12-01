<?= $this->extend('layouts/user_layout') ?>
<?= $this->section('content') ?>

<div class="container py-5">
    <h3 class="mb-4 text-center text-dark">Available Workouts</h3>
    <div class="row" id="workoutsContainer">
        <?php foreach($workouts as $w): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow border-0" style="border-radius:12px; overflow:hidden;">
                    <!-- Workout Image -->
                    <img src="<?= !empty($w['image']) ? base_url('uploads/workouts/'.$w['image']) : 'https://source.unsplash.com/500x300/?fitness,'.urlencode($w['title']) ?>" 
                         class="card-img-top" alt="<?= esc($w['title']) ?>" style="height: 200px; object-fit: cover;">
                    
                    <!-- Card Body -->
                    <div class="card-body text-center" style="background: linear-gradient(180deg, #fff 0%, #ffe5e0 100%);">
                        <h5 class="card-title fw-bold" style="color:#FF4B2B;"><?= esc($w['title']) ?></h5>
                        <p class="card-text text-muted"><?= esc($w['description']) ?></p>
                        <p class="fw-semibold text-success">₱<?= number_format($w['price'],2) ?> | <?= $w['duration_minutes'] ?> min</p>
                        <button class="btn book-now-btn" style="background-color:#FF4B2B; color:#fff; font-weight:600;"
                                data-id="<?= $w['id'] ?>" 
                                data-title="<?= esc($w['title']) ?>"
                                data-image="<?= !empty($w['image']) ? base_url('uploads/workouts/'.$w['image']) : 'https://source.unsplash.com/500x300/?fitness,'.urlencode($w['title']) ?>">
                            Book Now
                        </button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Booking Modal -->
<div class="modal fade" id="bookingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border-radius:12px; overflow:hidden;">
            <div class="modal-header" style="background: linear-gradient(90deg, #FF416C, #FF4B2B); color:#fff;">
                <h5 class="modal-title" id="bookingModalTitle">Book Workout</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            <div class="modal-body">
                <div class="row gx-4 gy-3">
                    
                    <!-- Left: Workout & Booking Form -->
                    <div class="col-md-6 border-end pe-4 text-center">
                        <img id="modalWorkoutImage" src="" class="img-fluid mb-3 rounded" style="height:150px; object-fit:cover;" alt="Workout Image">
                        <h6 class="mb-3 fw-bold" id="modalWorkoutName" style="color:#FF4B2B;">Workout: --</h6>
                        
                        <form id="bookingForm">
                            <input type="hidden" name="workout_id" id="modalWorkoutId">

                            <div class="mb-3 text-start">
                                <label class="form-label fw-semibold">Select Trainer</label>
                                <select class="form-select" id="modalTrainerSelect" name="trainer_id" required>
                                    <option value="">-- Select Trainer --</option>
                                    <?php foreach($trainers as $t): ?>
                                        <option value="<?= $t['id'] ?>" 
                                                data-photo="<?= !empty($t['photo']) ? base_url('uploads/trainers/'.$t['photo']) : base_url('images/default-avatar.png') ?>" 
                                                data-bio="<?= esc($t['bio']) ?>" 
                                                data-phone="<?= esc($t['phone']) ?>" 
                                                data-fullname="<?= esc($t['fullname']) ?>">
                                            <?= esc($t['fullname']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3 text-start">
                                <label class="form-label fw-semibold">Select Date</label>
                                <input type="date" name="booking_date" class="form-control" required>
                            </div>

                            <button type="submit" class="btn w-100 mt-4 fw-semibold" style="background-color:#FF4B2B; color:#fff;">Book Now</button>
                        </form>
                    </div>

                    <!-- Right: Trainer Profile Preview -->
                    <div class="col-md-6 text-center">
                        <div class="mb-3">
                            <img src="<?= base_url('images/default-avatar.png') ?>" id="modalTrainerPhoto" class="rounded-circle mb-3 border border-2" width="150" alt="Trainer Photo">
                        </div>
                        <h5 id="modalTrainerName" class="fw-bold" style="color:#FF4B2B;">Select a Trainer</h5>
                        <p id="modalTrainerBio" class="text-muted fst-italic">Trainer bio will appear here.</p>
                        <p id="modalTrainerPhone" class="fw-semibold"></p>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- Booking Confirmation Modal -->
<div class="modal fade" id="bookingConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:12px; overflow:hidden;">
            <div class="modal-header" style="background-color:#28a745; color:#fff;">
                <h5 class="modal-title">Booking Confirmed!</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <h6 class="mb-3">Your workout has been successfully booked.</h6>
                <p>Your Booking Code:</p>
                <h3 class="fw-bold text-primary" id="bookingCode"></h3>
                <button type="button" class="btn btn-success mt-3" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modalWorkoutName = document.getElementById('modalWorkoutName');
    const modalWorkoutId = document.getElementById('modalWorkoutId');
    const modalWorkoutImage = document.getElementById('modalWorkoutImage');
    const modalTrainerSelect = document.getElementById('modalTrainerSelect');
    const modalTrainerName = document.getElementById('modalTrainerName');
    const modalTrainerBio = document.getElementById('modalTrainerBio');
    const modalTrainerPhone = document.getElementById('modalTrainerPhone');
    const modalTrainerPhoto = document.getElementById('modalTrainerPhoto');
    const bookingForm = document.getElementById('bookingForm');
    const bookingCodeText = document.getElementById('bookingCode');

    const bookingModal = new bootstrap.Modal(document.getElementById('bookingModal'));
    const bookingConfirmModal = new bootstrap.Modal(document.getElementById('bookingConfirmModal'));

    // Populate modal when "Book Now" is clicked
    document.querySelectorAll('.book-now-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const workoutId = this.getAttribute('data-id');
            const workoutTitle = this.getAttribute('data-title');
            const workoutImage = this.getAttribute('data-image');

            modalWorkoutId.value = workoutId;
            modalWorkoutName.textContent = `Workout: ${workoutTitle}`;
            modalWorkoutImage.src = workoutImage;

            modalTrainerName.textContent = 'Select a Trainer';
            modalTrainerBio.textContent = 'Trainer bio will appear here.';
            modalTrainerPhone.textContent = '';
            modalTrainerPhoto.src = '<?= base_url('images/default-avatar.png') ?>';
            modalTrainerSelect.value = '';

            bookingModal.show();
        });
    });

    // Update Trainer Profile dynamically
    modalTrainerSelect.addEventListener('change', () => {
        const selected = modalTrainerSelect.options[modalTrainerSelect.selectedIndex];
        modalTrainerName.textContent = selected.getAttribute('data-fullname') || selected.text;
        modalTrainerBio.textContent = selected.getAttribute('data-bio') || 'Trainer bio will appear here.';
        modalTrainerPhone.textContent = selected.getAttribute('data-phone') ? `Contact: ${selected.getAttribute('data-phone')}` : '';
        modalTrainerPhoto.src = selected.getAttribute('data-photo') || '<?= base_url('images/default-avatar.png') ?>';
    });

    // Handle form submission via AJAX
   bookingForm.addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(bookingForm);

    fetch('<?= site_url('user/bookWorkout') ?>', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(res => res.json())
    .then(data => {
        if(data.success) {
            const code = data.booking_code;
            bookingCodeText.textContent = code;

            bootstrap.Modal.getInstance(document.getElementById('bookingModal')).hide();
            bookingConfirmModal.show();
        } else {
            alert('Failed to book workout. Try again.');
        }
    })
    .catch(err => console.error(err));
});

});


</script>

<?= $this->endSection() ?>
