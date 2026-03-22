<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

$pageTitle = 'Admin Dashboard';
$computers = getAllComputers();
$analytics = getAnalytics();

require_once __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Admin CMS</h1>
        <p class="text-secondary mb-0">Manage computer listings and review basic analytics.</p>
    </div>
    <a href="<?= e(url('admin/create.php')); ?>" class="btn btn-primary">Add New Computer</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <p class="text-secondary mb-2">Total computers</p>
                <h2 class="display-6 mb-0"><?= (int) $analytics['total']; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <p class="text-secondary mb-2">Average price</p>
                <h2 class="display-6 mb-0"><?= formatPrice($analytics['average_price']); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <p class="text-secondary mb-2">Count by type</p>
                <ul class="list-unstyled mb-0">
                    <?php foreach ($analytics['counts_by_type'] as $type => $count): ?>
                        <li><strong><?= ucfirst(e($type)); ?>:</strong> <?= (int) $count; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Type</th>
                        <th>Processor</th>
                        <th>RAM</th>
                        <th>Storage</th>
                        <th>Price</th>
                        <th>Created</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($computers)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-4">No computers found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($computers as $computer): ?>
                            <tr>
                                <td><?= (int) $computer['id']; ?></td>
                                <td><span class="badge text-bg-secondary"><?= ucfirst(e($computer['type'])); ?></span></td>
                                <td><?= e($computer['processor']); ?></td>
                                <td><?= e($computer['ram']); ?></td>
                                <td><?= e($computer['storage']); ?></td>
                                <td><?= formatPrice($computer['price']); ?></td>
                                <td><?= e(date('M d, Y', strtotime($computer['created_at']))); ?></td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= e(url('product.php?id=' . (int) $computer['id'])); ?>" class="btn btn-outline-secondary">View</a>
                                        <a href="<?= e(url('admin/edit.php?id=' . (int) $computer['id'])); ?>" class="btn btn-outline-primary">Edit</a>
                                        <a href="<?= e(url('admin/delete.php?id=' . (int) $computer['id'])); ?>" class="btn btn-outline-danger" onclick="return confirm('Delete this computer?');">Delete</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
