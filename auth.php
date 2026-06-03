<?php

declare(strict_types=1);

require_once __DIR__ . '/db.php';

function currentUser(): ?array
{
    if (empty($_SESSION['staff_user'])) {
        return null;
    }

    return $_SESSION['staff_user'];
}

function requireStaff(): array
{
    $user = currentUser();

    if ($user === null) {
        header('Location: staff_login.php');
        exit;
    }

    return $user;
}

function canAccess(string $permission, array $user): bool
{
    $rolePermissions = [
        'admin'          => ['users', 'reports', 'clinic', 'products', 'payments', 'clients', 'pets', 'appointments', 'medical', 'suppliers', 'reminders', 'questions', 'inventory'],
        'veteriner'      => ['appointments', 'medical', 'reminders', 'questions'],
        'receptionist'   => ['clients', 'pets', 'appointments', 'reminders'],
        'cashier'        => ['payments', 'products', 'inventory', 'reminders'],
        'inventory_staff'=> ['products', 'suppliers', 'reminders', 'inventory'],
    ];

    $role = $user['role'] ?? '';

    return in_array($permission, $rolePermissions[$role] ?? [], true);
}

function roleLabel(string $role): string
{
    return [
        'admin'          => 'Admin',
        'receptionist'   => 'Recepsionist',
        'veteriner'      => 'Veteriner',
        'cashier'        => 'Kasier',
        'inventory_staff'=> 'Magazinier',
    ][$role] ?? $role;
}