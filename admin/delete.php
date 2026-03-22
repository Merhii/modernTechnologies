<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id) {
    deleteComputer($id);
}

header('Location: ' . url('admin/index.php'));
exit;
