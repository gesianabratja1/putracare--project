<?php

declare(strict_types=1);

function getDbConfig(): array
{
    return require __DIR__ . '/config.php';
}

function getDatabaseError(): ?string
{
    return $GLOBALS['putracare_database_error'] ?? null;
}

function getPdo(): ?PDO
{
    static $pdo = null;
    static $attempted = false;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    if ($attempted) {
        return null;
    }

    $attempted = true;
    $config = getDbConfig();
    $db = $config['db'];
    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=%s',
        $db['host'],
        $db['port'],
        $db['name'],
        $db['charset']
    );

    try {
        $pdo = new PDO($dsn, $db['user'], $db['pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (PDOException $exception) {
        $GLOBALS['putracare_database_error'] = $exception->getMessage();
        return null;
    }

    $GLOBALS['putracare_database_error'] = null;
    return $pdo;
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function fetchRows(string $table, array $fallback = [], string $orderBy = 'sort_order ASC, id ASC', ?int $limit = null): array
{
    $pdo = getPdo();

    if (!$pdo instanceof PDO) {
        return $fallback;
    }

    $allowedTables = [
        'services',
        'tips',
        'animal_guides',
        'questions',
        'clients',
        'pets',
        'appointments',
        'medical_records',
        'products',
        'suppliers',
        'invoices',
        'sales',
        'product_orders',
        'users',
    ];

    $allowedOrderBy = [
        'sort_order ASC, id ASC',
        'created_at DESC',
        'appointment_at ASC',
        'expiry_date ASC',
        'name ASC',
        'full_name ASC',
        'id DESC',
    ];

    if (!in_array($table, $allowedTables, true) || !in_array($orderBy, $allowedOrderBy, true)) {
        return $fallback;
    }

    try {
        $sql = "SELECT * FROM {$table} ORDER BY {$orderBy}";

        if ($limit !== null) {
            $sql .= ' LIMIT ' . max(1, min(100, $limit));
        }

        $statement = $pdo->query($sql);
        $rows = $statement->fetchAll();
    } catch (PDOException $exception) {
        $GLOBALS['putracare_database_error'] = $exception->getMessage();
        return $fallback;
    }

    return $rows ?: $fallback;
}

function fetchSingleById(string $table, int $id): ?array
{
    $pdo = getPdo();
    $allowedTables = ['clients', 'pets', 'appointments', 'products', 'users'];

    if (!$pdo instanceof PDO || !in_array($table, $allowedTables, true)) {
        return null;
    }

    try {
        $statement = $pdo->prepare("SELECT * FROM {$table} WHERE id = :id LIMIT 1");
        $statement->execute(['id' => $id]);
        $row = $statement->fetch();
    } catch (PDOException $exception) {
        $GLOBALS['putracare_database_error'] = $exception->getMessage();
        return null;
    }

    return $row ?: null;
}

function missingRequiredTables(PDO $pdo): array
{
    $requiredTables = [
        'services',
        'tips',
        'animal_guides',
        'questions',
        'users',
        'clients',
        'pets',
        'appointments',
        'medical_records',
        'products',
        'suppliers',
        'invoices',
        'sales',
        'product_orders',
    ];
    $missingTables = [];

    foreach ($requiredTables as $table) {
        try {
            $statement = $pdo->prepare(
                'SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = :table_name'
            );
            $statement->execute(['table_name' => $table]);

            if ((int) $statement->fetchColumn() === 0) {
                $missingTables[] = $table;
            }
        } catch (PDOException $exception) {
            $GLOBALS['putracare_database_error'] = $exception->getMessage();
            return $requiredTables;
        }
    }

    return $missingTables;
}


