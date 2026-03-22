<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Browse Computers';
$computers = getAllComputers();

require_once __DIR__ . '/includes/header.php';
?>
<section class="hero p-4 p-md-5 mb-4 shadow-sm">
    <div class="row align-items-center">
        <div class="col-lg-8">
            <h1 class="display-6 fw-bold">Find your next computer</h1>
            <p class="lead mb-0">Browse new, used, and refurbished computers in a clean, simple catalog.</p>
        </div>
        <div class="col-lg-4 mt-3 mt-lg-0 text-lg-end">
            <a href="<?= e(url('admin/index.php')); ?>" class="btn btn-light btn-lg">Open Admin CMS</a>
        </div>
    </div>
</section>

<?php if (empty($computers)): ?>
    <div class="alert alert-info">No computers available yet. Add one from the admin CMS.</div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($computers as $computer): ?>
            <div class="col-md-6 col-xl-4">
                <div class="card card-hover h-100 shadow-sm border-0">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="badge text-bg-dark"><?= ucfirst(e($computer['type'])); ?></span>
                            <span class="fs-5 fw-bold text-primary"><?= formatPrice($computer['price']); ?></span>
                        </div>
                        <h2 class="h5"><?= e($computer['processor']); ?></h2>
                        <ul class="list-unstyled text-secondary small mb-4">
                            <li><strong>RAM:</strong> <?= e($computer['ram']); ?></li>
                            <li><strong>Storage:</strong> <?= e($computer['storage']); ?></li>
                            <li><strong>Screen:</strong> <?= e($computer['screen']); ?></li>
                            <li><strong>GPU:</strong> <?= e($computer['gpu']); ?></li>
                        </ul>
                        <a href="<?= e(url('product.php?id=' . (int) $computer['id'])); ?>" class="btn btn-outline-primary mt-auto">View details</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
