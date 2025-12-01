<?= $this->extend('layouts/admin_layout') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h2>Edit Trainer</h2>
        <a href="<?= site_url('admin/trainers') ?>" class="btn btn-secondary btn-sm">Back to Trainers</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="<?= site_url('admin/trainers/update/'.$trainer['id']) ?>" method="post" enctype="multipart/form-data">
                
                <div class="mb-3 text-center">
                    <?php
                        $photoPath = !empty($trainer['photo']) && file_exists(FCPATH.'uploads/trainers/'.$trainer['photo'])
                                     ? base_url('uploads/trainers/'.$trainer['photo'])
                                     : base_url('uploads/trainers/default.png');
                    ?>
                    <img src="<?= $photoPath ?>" alt="Trainer Photo" class="rounded-circle mb-3" width="150" id="photoPreview">
                </div>

                <div class="mb-3">
                    <label for="photo" class="form-label">Trainer Photo</label>
                    <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                </div>

                <div class="mb-3">
                    <label for="fullname" class="form-label">Full Name</label>
                    <input type="text" class="form-control" id="fullname" name="fullname" value="<?= esc($trainer['fullname']) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" class="form-control" id="phone" name="phone" value="<?= esc($trainer['phone']) ?>">
                </div>

                <div class="mb-3">
                    <label for="bio" class="form-label">Bio</label>
                    <textarea class="form-control" id="bio" name="bio" rows="4"><?= esc($trainer['bio']) ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Update Trainer</button>
            </form>
        </div>
    </div>
</div>

<!-- Toast Notification Container -->
<div class="position-fixed top-0 end-0 p-3" style="z-index: 1055;">
    <?php if(session()->getFlashdata('success')): ?>
    <div class="toast align-items-center text-bg-success border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body">
                <?= session()->getFlashdata('success') ?>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
    <?php endif; ?>

    <?php if(session()->getFlashdata('error')): ?>
    <div class="toast align-items-center text-bg-danger border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body">
                <?= session()->getFlashdata('error') ?>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Show Toasts automatically
    const toastElList = [].slice.call(document.querySelectorAll('.toast'));
    toastElList.forEach(toastEl => {
        const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
        toast.show();
    });

    // Preview selected photo before upload
    const photoInput = document.getElementById('photo');
    const photoPreview = document.getElementById('photoPreview');

    photoInput.addEventListener('change', () => {
        const file = photoInput.files[0];
        if(file){
            const reader = new FileReader();
            reader.onload = e => {
                photoPreview.src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });
</script>
