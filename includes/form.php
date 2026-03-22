<?php
/** @var array $formData */
/** @var array $errors */
/** @var string $submitLabel */
?>
<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?= e($error); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" class="card shadow-sm border-0">
    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-md-6">
                <label for="type" class="form-label">Type</label>
                <select name="type" id="type" class="form-select" required>
                    <option value="">Select type</option>
                    <?php foreach (COMPUTER_TYPES as $type): ?>
                        <option value="<?= e($type); ?>" <?= ($formData['type'] ?? '') === $type ? 'selected' : ''; ?>>
                            <?= ucfirst(e($type)); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label for="price" class="form-label">Price (USD)</label>
                <input type="number" step="0.01" min="0" name="price" id="price" class="form-control" value="<?= e((string) ($formData['price'] ?? '')); ?>" required>
            </div>
            <div class="col-md-6">
                <label for="processor" class="form-label">Processor</label>
                <input type="text" name="processor" id="processor" class="form-control" value="<?= e($formData['processor'] ?? ''); ?>" required>
            </div>
            <div class="col-md-6">
                <label for="ram" class="form-label">RAM</label>
                <input type="text" name="ram" id="ram" class="form-control" value="<?= e($formData['ram'] ?? ''); ?>" required>
            </div>
            <div class="col-md-6">
                <label for="screen" class="form-label">Screen</label>
                <input type="text" name="screen" id="screen" class="form-control" value="<?= e($formData['screen'] ?? ''); ?>" required>
            </div>
            <div class="col-md-6">
                <label for="storage" class="form-label">Storage</label>
                <input type="text" name="storage" id="storage" class="form-control" value="<?= e($formData['storage'] ?? ''); ?>" required>
            </div>
            <div class="col-12">
                <label for="gpu" class="form-label">GPU</label>
                <input type="text" name="gpu" id="gpu" class="form-control" value="<?= e($formData['gpu'] ?? ''); ?>" required>
            </div>
        </div>
    </div>
    <div class="card-footer bg-white border-0 px-4 pb-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary"><?= e($submitLabel); ?></button>
        <a href="<?= e(url('admin/index.php')); ?>" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>
