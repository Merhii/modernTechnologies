<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$computer = $id ? getComputerById($id) : null;

$pageTitle = $computer ? 'Computer Details' : 'Computer Not Found';
require_once __DIR__ . '/includes/header.php';
?>
<?php if (!$computer): ?>
    <div class="alert alert-warning">The requested computer was not found.</div>
    <a href="<?= e(url('index.php')); ?>" class="btn btn-primary">Back to listing</a>
<?php else: ?>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                        <div>
                            <span class="badge text-bg-dark mb-2"><?= ucfirst(e($computer['type'])); ?></span>
                            <h1 class="h3 mb-0"><?= e($computer['processor']); ?></h1>
                        </div>
                        <div class="text-primary fs-3 fw-bold"><?= formatPrice($computer['price']); ?></div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6"><strong>RAM:</strong> <?= e($computer['ram']); ?></div>
                        <div class="col-md-6"><strong>Screen:</strong> <?= e($computer['screen']); ?></div>
                        <div class="col-md-6"><strong>Storage:</strong> <?= e($computer['storage']); ?></div>
                        <div class="col-md-6"><strong>GPU:</strong> <?= e($computer['gpu']); ?></div>
                        <div class="col-md-6"><strong>Created:</strong> <?= e(date('M d, Y', strtotime($computer['created_at']))); ?></div>
                        <div class="col-md-6"><strong>ID:</strong> #<?= (int) $computer['id']; ?></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h2 class="h5">Quick actions</h2>
                    <p class="text-secondary">Want to manage the catalog? Use the admin CMS to edit this listing.</p>
                    <div class="d-grid gap-2">
                        <a href="<?= e(url('index.php')); ?>" class="btn btn-outline-secondary">Back to listing</a>
                        <a href="<?= e(url('admin/edit.php?id=' . (int) $computer['id'])); ?>" class="btn btn-primary">Edit in admin</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
