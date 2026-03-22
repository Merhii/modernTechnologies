<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$computer = $id ? getComputerById($id) : null;

if (!$computer) {
    http_response_code(404);
    $pageTitle = 'Computer Not Found';
    require_once __DIR__ . '/../includes/header.php';
    echo '<div class="alert alert-warning">Computer not found.</div>';
    echo '<a href="' . e(url('admin/index.php')) . '" class="btn btn-primary">Back to dashboard</a>';
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

$pageTitle = 'Edit Computer';
$errors = [];
$formData = $computer;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $validation = validateComputerData($_POST);
    $errors = $validation['errors'];
    $formData = array_merge($computer, $validation['data']);

    if (empty($errors)) {
        updateComputer($id, $validation['data']);
        header('Location: ' . url('admin/index.php'));
        exit;
    }
}

$submitLabel = 'Update Computer';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="mb-4">
    <h1 class="h3 mb-1">Edit Computer #<?= (int) $computer['id']; ?></h1>
    <p class="text-secondary mb-0">Update the specifications or pricing of this listing.</p>
</div>
<?php require __DIR__ . '/../includes/form.php'; ?>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
