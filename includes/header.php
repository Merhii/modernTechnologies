<?php
/** @var string $pageTitle */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Computer Listing'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card-hover:hover { transform: translateY(-4px); transition: .2s ease-in-out; }
        .hero { background: linear-gradient(135deg, #212529, #495057); color: #fff; border-radius: 1rem; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="<?= e(url('index.php')); ?>">Computer Listing</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="<?= e(url('index.php')); ?>">Home</a>
            <a class="nav-link" href="<?= e(url('admin/index.php')); ?>">Admin CMS</a>
        </div>
    </div>
</nav>
<main class="container pb-5">
