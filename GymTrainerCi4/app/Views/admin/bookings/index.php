<?= $this->extend('layouts/admin_layout') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h2>Bookings</h2>
    </div>

    <!-- Table of Bookings -->
    <div class="table-responsive shadow-sm">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Trainer</th>
                    <th>Workout</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($bookings)): ?>
                    <?php foreach($bookings as $b): ?>
                        <tr>
                            <td><?= $b['id'] ?></td>
                            <td><?= esc($b['user_fullname']) ?></td>
                            <td><?= esc($b['trainer_fullname']) ?></td>
                            <td><?= esc($b['workout_title']) ?></td>
                            <td><?= esc($b['status']) ?></td>
                            <td><?= esc($b['created_at']) ?></td>
                            <td>
                                <form action="<?= site_url('admin/bookings/update-status/'.$b['id']) ?>" method="post" class="d-inline">
                                    <select name="status" class="form-select form-select-sm d-inline w-auto">
                                        <option value="pending" <?= $b['status']=='pending'?'selected':'' ?>>Pending</option>
                                        <option value="confirmed" <?= $b['status']=='confirmed'?'selected':'' ?>>Confirmed</option>
                                        <option value="cancelled" <?= $b['status']=='cancelled'?'selected':'' ?>>Cancelled</option>
                                    </select>
                                    <button class="btn btn-sm btn-primary">Update</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center">No bookings found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
