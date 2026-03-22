<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

const COMPUTER_TYPES = ['new', 'used', 'refurbished'];


function baseUrl(): string
{
    static $baseUrl = null;

    if ($baseUrl !== null) {
        return $baseUrl;
    }

    $documentRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
    $projectRoot = realpath(__DIR__ . '/..');

    if ($documentRoot && $projectRoot && str_starts_with($projectRoot, $documentRoot)) {
        $relativePath = str_replace(DIRECTORY_SEPARATOR, '/', substr($projectRoot, strlen($documentRoot)));
        $baseUrl = rtrim($relativePath, '/');
        return $baseUrl;
    }

    $baseUrl = '';
    return $baseUrl;
}

function url(string $path = ''): string
{
    return baseUrl() . '/' . ltrim($path, '/');
}

function getAllComputers(): array
{
    $sql = 'SELECT * FROM computers ORDER BY created_at DESC, id DESC';
    return getPDO()->query($sql)->fetchAll();
}

function getComputerById(int $id): ?array
{
    $sql = 'SELECT * FROM computers WHERE id = :id';
    $statement = getPDO()->prepare($sql);
    $statement->execute(['id' => $id]);
    $computer = $statement->fetch();

    return $computer ?: null;
}

function createComputer(array $data): bool
{
    $sql = 'INSERT INTO computers (type, price, processor, ram, screen, storage, gpu) VALUES (:type, :price, :processor, :ram, :screen, :storage, :gpu)';

    $statement = getPDO()->prepare($sql);

    return $statement->execute([
        'type' => $data['type'],
        'price' => $data['price'],
        'processor' => $data['processor'],
        'ram' => $data['ram'],
        'screen' => $data['screen'],
        'storage' => $data['storage'],
        'gpu' => $data['gpu'],
    ]);
}

function updateComputer(int $id, array $data): bool
{
    $sql = 'UPDATE computers SET type = :type, price = :price, processor = :processor, ram = :ram, screen = :screen, storage = :storage, gpu = :gpu WHERE id = :id';

    $statement = getPDO()->prepare($sql);

    return $statement->execute([
        'id' => $id,
        'type' => $data['type'],
        'price' => $data['price'],
        'processor' => $data['processor'],
        'ram' => $data['ram'],
        'screen' => $data['screen'],
        'storage' => $data['storage'],
        'gpu' => $data['gpu'],
    ]);
}

function deleteComputer(int $id): bool
{
    $sql = 'DELETE FROM computers WHERE id = :id';
    $statement = getPDO()->prepare($sql);

    return $statement->execute(['id' => $id]);
}

function getAnalytics(): array
{
    $pdo = getPDO();

    $total = (int) $pdo->query('SELECT COUNT(*) FROM computers')->fetchColumn();
    $averagePrice = (float) ($pdo->query('SELECT COALESCE(AVG(price), 0) FROM computers')->fetchColumn() ?: 0);

    $typeStatement = $pdo->query('SELECT type, COUNT(*) AS total FROM computers GROUP BY type');
    $countsByType = array_fill_keys(COMPUTER_TYPES, 0);

    foreach ($typeStatement->fetchAll() as $row) {
        $countsByType[$row['type']] = (int) $row['total'];
    }

    return [
        'total' => $total,
        'average_price' => $averagePrice,
        'counts_by_type' => $countsByType,
    ];
}

function validateComputerData(array $input): array
{
    $errors = [];

    $type = trim($input['type'] ?? '');
    $price = trim((string) ($input['price'] ?? ''));
    $processor = trim($input['processor'] ?? '');
    $ram = trim($input['ram'] ?? '');
    $screen = trim($input['screen'] ?? '');
    $storage = trim($input['storage'] ?? '');
    $gpu = trim($input['gpu'] ?? '');

    if (!in_array($type, COMPUTER_TYPES, true)) {
        $errors[] = 'Please select a valid computer type.';
    }

    if ($price === '' || !is_numeric($price) || (float) $price < 0) {
        $errors[] = 'Please enter a valid price.';
    }

    foreach ([
        'processor' => $processor,
        'ram' => $ram,
        'screen' => $screen,
        'storage' => $storage,
        'gpu' => $gpu,
    ] as $field => $value) {
        if ($value === '') {
            $errors[] = ucfirst($field) . ' is required.';
        }
    }

    return [
        'errors' => $errors,
        'data' => [
            'type' => $type,
            'price' => number_format((float) $price, 2, '.', ''),
            'processor' => $processor,
            'ram' => $ram,
            'screen' => $screen,
            'storage' => $storage,
            'gpu' => $gpu,
        ],
    ];
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function formatPrice(float|string $price): string
{
    return '$' . number_format((float) $price, 2);
}
