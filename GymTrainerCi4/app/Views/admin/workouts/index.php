<?= $this->extend('layouts/admin_layout') ?>
<?= $this->section('content') ?>

<div class="container-fluid">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h2>Workouts</h2>
        <!-- Button triggers Offcanvas -->
        <button class="btn btn-primary btn-sm" data-bs-toggle="offcanvas" data-bs-target="#createWorkoutOffcanvas">
            <i class="bi bi-plus-circle me-1"></i> Create Workout
        </button>
    </div>

    <!-- Workouts Table -->
    <div class="table-responsive shadow-sm">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Price (₱)</th>
                    <th>Duration (min)</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($workouts)): ?>
                    <?php foreach($workouts as $w): ?>
                        <tr>
                            <td><?= $w['id'] ?></td>
                            <td>
                                <img src="<?= $w['image'] ? base_url('uploads/workouts/'.$w['image']) : 'https://via.placeholder.com/50' ?>" 
                                     width="50" class="rounded" alt="Workout Image">
                            </td>
                            <td><?= esc($w['title']) ?></td>
                            <td><?= number_format($w['price'], 2) ?></td>
                            <td><?= $w['duration_minutes'] ?></td>
                            <td>
                                <a href="<?= site_url('admin/workouts/edit/'.$w['id']) ?>" class="btn btn-sm btn-warning me-1">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <a href="<?= site_url('admin/workouts/delete/'.$w['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                    <i class="bi bi-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center">No workouts found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<!-- Offcanvas Slide Form for Creating Workout -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="createWorkoutOffcanvas" aria-labelledby="createWorkoutLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="createWorkoutLabel">Create Workout</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <!-- Added enctype for file upload -->
        <form action="<?= site_url('admin/workouts/store') ?>" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input class="form-control" id="title" name="title" placeholder="Workout title" required>
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">Price</label>
                <input class="form-control" id="price" name="price" type="number" step="0.01" placeholder="₱0.00" required>
            </div>
            <div class="mb-3">
                <label for="duration_minutes" class="form-label">Duration (minutes)</label>
                <input class="form-control" id="duration_minutes" name="duration_minutes" type="number" value="60" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="4" placeholder="Brief workout description"></textarea>
            </div>
            <div class="mb-3">
                <label for="image" class="form-label">Workout Image</label>
                <input type="file" class="form-control" id="image" name="image" accept="image/*">
            </div>
            <button type="submit" class="btn btn-primary">Save Workout</button>
        </form>
    </div>
</div>

<?= $this->endSection() ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
