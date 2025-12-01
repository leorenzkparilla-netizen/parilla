<?= $this->extend('layouts/admin_layout') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h2>Trainers</h2>
        <button class="btn btn-primary btn-sm" data-bs-toggle="offcanvas" data-bs-target="#createTrainerOffcanvas">
            + Create Trainer
        </button>
    </div>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($trainers)): ?>
                    <?php foreach($trainers as $t): ?>
                        <tr>
                            <td><?= $t['id'] ?></td>
                            <td><?= esc($t['fullname']) ?></td>
                            <td><?= esc($t['phone']) ?></td>
                            <td>
                                <a href="<?= site_url('admin/trainers/edit/'.$t['id']) ?>" class="btn btn-sm btn-warning me-1">Edit</a>
                                <a href="<?= site_url('admin/trainers/delete/'.$t['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center">No trainers found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Offcanvas Slide Form -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="createTrainerOffcanvas">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Create Trainer</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <form action="<?= site_url('admin/trainers/store') ?>" method="post">
            <div class="mb-3">
                <label for="fullname" class="form-label">Full Name</label>
                <input type="text" class="form-control" id="fullname" name="fullname" placeholder="Trainer full name" required>
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">Phone</label>
                <input type="text" class="form-control" id="phone" name="phone" placeholder="Trainer phone number">
            </div>

            <div class="mb-3">
                <label for="bio" class="form-label">Bio</label>
                <textarea class="form-control" id="bio" name="bio" rows="4" placeholder="Brief biography"></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Save Trainer</button>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
