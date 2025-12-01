<?= $this->extend('layouts/admin_layout') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h2>Edit Workout</h2>
        <a href="<?= site_url('admin/workouts') ?>" class="btn btn-secondary btn-sm">Back to Workouts</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <!-- Add enctype for file upload -->
            <form action="<?= site_url('admin/workouts/update/'.$workout['id']) ?>" method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" class="form-control" id="title" name="title" value="<?= esc($workout['title']) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="price" class="form-label">Price</label>
                    <input type="number" step="0.01" class="form-control" id="price" name="price" value="<?= esc($workout['price']) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="duration_minutes" class="form-label">Duration (minutes)</label>
                    <input type="number" class="form-control" id="duration_minutes" name="duration_minutes" value="<?= esc($workout['duration_minutes']) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="4"><?= esc($workout['description']) ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label">Workout Image</label>
                    <input type="file" class="form-control mb-2" id="image" name="image" accept="image/*">
                    
                    <?php if(!empty($workout['image'])): ?>
                        <img src="<?= base_url('uploads/workouts/'.$workout['image']) ?>" 
                             alt="Workout Image" width="150" class="rounded">
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary">Update Workout</button>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
