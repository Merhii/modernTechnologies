<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

$pageTitle = 'Add Computer';
$errors = [];
$formData = [
    'type' => '',
    'price' => '',
    'processor' => '',
    'ram' => '',
    'screen' => '',
    'storage' => '',
    'gpu' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $validation = validateComputerData($_POST);
    $errors = $validation['errors'];
    $formData = $validation['data'];

    if (empty($errors)) {
        createComputer($formData);
        header('Location: ' . url('admin/index.php'));
        exit;
    }
}

$submitLabel = 'Create Computer';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="mb-4">
    <h1 class="h3 mb-1">Add New Computer</h1>
    <p class="text-secondary mb-0">Create a new listing for the public catalog.</p>
</div>
<?php require __DIR__ . '/../includes/form.php'; ?>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
