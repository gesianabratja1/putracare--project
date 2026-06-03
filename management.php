<?php
 
declare(strict_types=1);
 
session_start();
require __DIR__ . '/auth.php';
 
$user = requireStaff();
$pdo = getPdo();
$flash = $_SESSION['staff_notice'] ?? null;
unset($_SESSION['staff_notice']);
 
function redirectManagement(): never
{
    header('Location: management.php');
    exit;
}
 
function requirePermissionForAction(string $permission, array $user): void
{
    if (!canAccess($permission, $user)) {
        $_SESSION['staff_notice'] = ['type' => 'error', 'message' => 'Roli yt nuk ka leje për këtë veprim.'];
        redirectManagement();
    }
}
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$pdo instanceof PDO) {
        $_SESSION['staff_notice'] = ['type' => 'error', 'message' => 'Databaza nuk është gati.'];
        redirectManagement();
    }
 
    $action = (string) ($_POST['action'] ?? '');
 
    try {
 
        if ($action === 'change_password') {
            $currentPassword = (string) ($_POST['current_password'] ?? '');
            $newPassword     = (string) ($_POST['new_password'] ?? '');
            $confirmPassword = (string) ($_POST['confirm_password'] ?? '');
            if (strlen($newPassword) < 8 || $newPassword !== $confirmPassword) {
                $_SESSION['staff_notice'] = ['type' => 'error', 'message' => 'Password-i i ri duhet të ketë të paktën 8 karaktere dhe konfirmimi duhet të përputhet.'];
                redirectManagement();
            }
            $stmt = $pdo->prepare('SELECT password_hash FROM users WHERE id = :id LIMIT 1');
            $stmt->execute(['id' => (int) $user['id']]);
            $row = $stmt->fetch();
            if (!$row || !password_verify($currentPassword, $row['password_hash'])) {
                $_SESSION['staff_notice'] = ['type' => 'error', 'message' => 'Password-i aktual nuk është i saktë.'];
                redirectManagement();
            }
            $stmt = $pdo->prepare('UPDATE users SET password_hash = :h WHERE id = :id');
            $stmt->execute(['h' => password_hash($newPassword, PASSWORD_DEFAULT), 'id' => (int) $user['id']]);
            $_SESSION['staff_notice'] = ['type' => 'success', 'message' => 'Password-i u ndryshua me sukses.'];
        }
 
        if ($action === 'add_client') {
            requirePermissionForAction('clients', $user);
            $assignedVetId  = $user['role'] === 'receptionist' ? (int) ($user['linked_vet_id'] ?? 0) : (int) ($_POST['assigned_vet_id'] ?? 0);
            $receptionistId = $user['role'] === 'receptionist' ? (int) $user['id'] : null;
            $stmt = $pdo->prepare('INSERT INTO clients (full_name, phone, email, address, assigned_vet_id, receptionist_id) VALUES (:full_name,:phone,:email,:address,:assigned_vet_id,:receptionist_id)');
            $stmt->execute([
                'full_name'       => trim((string) $_POST['full_name']),
                'phone'           => trim((string) $_POST['phone']),
                'email'           => trim((string) $_POST['email']) ?: null,
                'address'         => trim((string) $_POST['address']) ?: null,
                'assigned_vet_id' => $assignedVetId ?: null,
                'receptionist_id' => $receptionistId,
            ]);
            $newClientId = (int) $pdo->lastInsertId();
            $petName     = trim((string) ($_POST['pet_name'] ?? ''));
            $petSpecies  = trim((string) ($_POST['pet_species'] ?? ''));
            $petGender   = trim((string) ($_POST['pet_gender'] ?? '')) ?: null;
            $petBreed    = trim((string) ($_POST['pet_breed'] ?? '')) ?: null;
            $petBirthdate = $_POST['pet_birthdate'] ?? null;
            if ($petName !== '' && $petSpecies !== '') {
                $stmt2 = $pdo->prepare('INSERT INTO pets (client_id, assigned_vet_id, name, species, breed, gender, birthdate) VALUES (:client_id,:assigned_vet_id,:name,:species,:breed,:gender,:birthdate)');
                $stmt2->execute([
                    'client_id'       => $newClientId,
                    'assigned_vet_id' => $assignedVetId ?: null,
                    'name'            => $petName,
                    'species'         => $petSpecies,
                    'breed'           => $petBreed,
                    'gender'          => $petGender,
                    'birthdate'       => $petBirthdate,
                ]);
            }
            $_SESSION['staff_notice'] = ['type' => 'success', 'message' => 'Klienti u shtua me sukses.'];
        }
 
        if ($action === 'add_pet') {
            requirePermissionForAction('pets', $user);
            $assignedVetId = $user['role'] === 'receptionist' ? (int) ($user['linked_vet_id'] ?? 0) : (int) ($_POST['assigned_vet_id'] ?? 0);
            $stmt = $pdo->prepare('INSERT INTO pets (client_id, assigned_vet_id, name, species, breed, gender, birthdate, notes) VALUES (:client_id,:assigned_vet_id,:name,:species,:breed,:gender,:birthdate,:notes)');
            $stmt->execute([
                'client_id'       => (int) $_POST['client_id'],
                'assigned_vet_id' => $assignedVetId ?: null,
                'name'            => trim((string) $_POST['name']),
                'species'         => trim((string) $_POST['species']),
                'breed'           => trim((string) $_POST['breed']) ?: null,
                'gender'          => trim((string) ($_POST['gender'] ?? '')) ?: null,
                'birthdate'       => $_POST['birthdate'] ?: null,
                'notes'           => trim((string) $_POST['notes']) ?: null,
            ]);
            $_SESSION['staff_notice'] = ['type' => 'success', 'message' => 'Kafsha u shtua.'];
        }
 
        if ($action === 'add_appointment') {
            requirePermissionForAction('appointments', $user);
            $assignedVetId  = $user['role'] === 'receptionist' ? (int) ($user['linked_vet_id'] ?? 0) : (int) ($_POST['assigned_vet_id'] ?? 0);
            $receptionistId = $user['role'] === 'receptionist' ? (int) $user['id'] : null;
            $stmt = $pdo->prepare('INSERT INTO appointments (name, contact, pet_type, pet_id, appointment_at, reason, message, assigned_vet_id, receptionist_id, status) VALUES (:name,:contact,:pet_type,:pet_id,:appointment_at,:reason,:message,:assigned_vet_id,:receptionist_id,:status)');
            $stmt->execute([
                'name'            => trim((string) $_POST['name']),
                'contact'         => trim((string) $_POST['contact']),
                'pet_type'        => trim((string) $_POST['pet_type']),
                'pet_id'          => $_POST['pet_id'] !== '' ? (int) $_POST['pet_id'] : null,
                'appointment_at'  => $_POST['appointment_at'],
                'reason'          => trim((string) $_POST['reason']) ?: null,
                'message'         => trim((string) $_POST['message']) ?: 'Oraret e takimeve nga stafi',
                'assigned_vet_id' => $assignedVetId ?: null,
                'receptionist_id' => $receptionistId,
                'status'          => 'scheduled',
            ]);
            $_SESSION['staff_notice'] = ['type' => 'success', 'message' => 'Orari i takimit u shtua.'];
        }
 
        if ($action === 'approve_appointment') {
            requirePermissionForAction('appointments', $user);
            $appointmentId = (int) ($_POST['appointment_id'] ?? 0);
            $stmt = $pdo->prepare('UPDATE appointments SET status = :status WHERE id = :id');
            $stmt->execute(['status' => 'scheduled', 'id' => $appointmentId]);
            $stmt2 = $pdo->prepare('SELECT * FROM appointments WHERE id = :id LIMIT 1');
            $stmt2->execute(['id' => $appointmentId]);
            $appt = $stmt2->fetch();
            if ($appt && !empty($appt['contact']) && filter_var($appt['contact'], FILTER_VALIDATE_EMAIL)) {
                $subject = 'PutraCare — Takimi juaj u konfirmua';
                $body    = "Përshëndetje {$appt['name']},\n\nTakimi juaj për {$appt['pet_type']} u konfirmua për datën: {$appt['appointment_at']}.\n\nFaleminderit!\nPutraCare";
                @mail($appt['contact'], $subject, $body, 'From: info@putracare.al');
            }
            $_SESSION['staff_notice'] = ['type' => 'success', 'message' => 'Takimi u aprovua dhe klienti u njoftua.'];
        }
 
        if ($action === 'cancel_appointment') {
            requirePermissionForAction('appointments', $user);
            $appointmentId  = (int) ($_POST['appointment_id'] ?? 0);
            $suggestedTime  = trim((string) ($_POST['suggested_time'] ?? ''));
            $stmt = $pdo->prepare('UPDATE appointments SET status = :status WHERE id = :id');
            $stmt->execute(['status' => 'cancelled', 'id' => $appointmentId]);
            $stmt2 = $pdo->prepare('SELECT * FROM appointments WHERE id = :id LIMIT 1');
            $stmt2->execute(['id' => $appointmentId]);
            $appt = $stmt2->fetch();
            if ($appt && !empty($appt['contact']) && filter_var($appt['contact'], FILTER_VALIDATE_EMAIL)) {
                $subject = 'PutraCare — Takimi juaj u anulua';
                $body    = "Përshëndetje {$appt['name']},\n\nNë fakt takimi juaj për {$appt['pet_type']} u anulua.";
                if ($suggestedTime !== '') {
                    $body .= "\n\nJu sugjerojmë një orar të ri: {$suggestedTime}.\nJu lutemi na kontaktoni për konfirmim.";
                }
                $body .= "\n\nFaleminderit!\nPutraCare\nTel: +355 69 486 8933";
                @mail($appt['contact'], $subject, $body, 'From: info@putracare.al');
            }
            $_SESSION['staff_notice'] = ['type' => 'success', 'message' => 'Takimi u anulua dhe klienti u njoftua.'];
        }
 
        if ($action === 'complete_appointment') {
            requirePermissionForAction('appointments', $user);
            $appointmentId = (int) ($_POST['appointment_id'] ?? 0);
            if ($appointmentId <= 0) {
                $_SESSION['staff_notice'] = ['type' => 'error', 'message' => 'Orari i takimit nuk është i vlefshëm.'];
                redirectManagement();
            }
            $stmt = $pdo->prepare('UPDATE appointments SET status = :status WHERE id = :id');
            $stmt->execute(['status' => 'completed', 'id' => $appointmentId]);
            $_SESSION['staff_notice'] = ['type' => 'success', 'message' => 'Orari i takimit u shënua si i kryer.'];
        }
 
        if ($action === 'add_medical_record') {
            requirePermissionForAction('medical', $user);
            $stmt = $pdo->prepare('INSERT INTO medical_records (pet_id, vet_id, diagnosis, treatment, prescription, next_vaccine_date, notes, visit_date) VALUES (:pet_id,:vet_id,:diagnosis,:treatment,:prescription,:next_vaccine_date,:notes,:visit_date)');
            $stmt->execute([
                'pet_id'            => (int) $_POST['pet_id'],
                'vet_id'            => (int) $user['id'],
                'diagnosis'         => trim((string) $_POST['diagnosis']),
                'treatment'         => trim((string) $_POST['treatment']),
                'prescription'      => trim((string) $_POST['prescription']) ?: null,
                'next_vaccine_date' => $_POST['next_vaccine_date'] ?: null,
                'notes'             => trim((string) $_POST['notes']) ?: null,
                'visit_date'        => $_POST['visit_date'] ?: date('Y-m-d'),
            ]);
            $_SESSION['staff_notice'] = ['type' => 'success', 'message' => 'Kartela mjekësore u ruajt.'];
        }
 
        if ($action === 'add_invoice') {
            requirePermissionForAction('payments', $user);
            $stmt = $pdo->prepare('INSERT INTO invoices (client_id, cashier_id, total_amount, paid_amount, payment_method, status, notes) VALUES (:client_id,:cashier_id,:total_amount,:paid_amount,:payment_method,:status,:notes)');
            $stmt->execute([
                'client_id'      => $_POST['client_id'] !== '' ? (int) $_POST['client_id'] : null,
                'cashier_id'     => (int) $user['id'],
                'total_amount'   => (float) $_POST['total_amount'],
                'paid_amount'    => (float) $_POST['paid_amount'],
                'payment_method' => $_POST['payment_method'],
                'status'         => $_POST['status'],
                'notes'          => trim((string) $_POST['notes']) ?: null,
            ]);
            $_SESSION['staff_notice'] = ['type' => 'success', 'message' => 'Fatura u ruajt.'];
        }
 
        if ($action === 'add_product') {
            requirePermissionForAction('products', $user);
            $stmt = $pdo->prepare('INSERT INTO products (name, category, sku, stock_quantity, price, purchase_date, expiry_date, supplier_id) VALUES (:name,:category,:sku,:stock_quantity,:price,:purchase_date,:expiry_date,:supplier_id)');
            $stmt->execute([
                'name'           => trim((string) $_POST['name']),
                'category'       => trim((string) $_POST['category']),
                'sku'            => trim((string) $_POST['sku']) ?: null,
                'stock_quantity' => (int) $_POST['stock_quantity'],
                'price'          => (float) $_POST['price'],
                'purchase_date'  => $_POST['purchase_date'] ?: null,
                'expiry_date'    => $_POST['expiry_date'] ?: null,
                'supplier_id'    => $_POST['supplier_id'] !== '' ? (int) $_POST['supplier_id'] : null,
            ]);
            $_SESSION['staff_notice'] = ['type' => 'success', 'message' => 'Produkti u shtua.'];
        }
 
        if ($action === 'record_sale') {
            requirePermissionForAction('payments', $user);
            $productId = (int) $_POST['product_id'];
            $quantity  = max(1, (int) $_POST['quantity']);
            $unitPrice = (float) $_POST['unit_price'];
            $stmt = $pdo->prepare('INSERT INTO sales (product_id, cashier_id, quantity, unit_price) VALUES (:product_id,:cashier_id,:quantity,:unit_price)');
            $stmt->execute(['product_id' => $productId, 'cashier_id' => (int) $user['id'], 'quantity' => $quantity, 'unit_price' => $unitPrice]);
            $stmt = $pdo->prepare('UPDATE products SET stock_quantity = GREATEST(stock_quantity - :quantity, 0) WHERE id = :product_id');
            $stmt->execute(['quantity' => $quantity, 'product_id' => $productId]);
            $_SESSION['staff_notice'] = ['type' => 'success', 'message' => 'Shitja u regjistrua.'];
        }
 
        if ($action === 'complete_product_order' || $action === 'cancel_product_order') {
            requirePermissionForAction('payments', $user);
            $orderId = (int) ($_POST['order_id'] ?? 0);
            if ($orderId <= 0) { $_SESSION['staff_notice'] = ['type' => 'error', 'message' => 'Porosia nuk është e vlefshme.']; redirectManagement(); }
            $pdo->beginTransaction();
            $stmt = $pdo->prepare('SELECT product_orders.*, products.stock_quantity, products.price FROM product_orders INNER JOIN products ON products.id = product_orders.product_id WHERE product_orders.id = :id LIMIT 1 FOR UPDATE');
            $stmt->execute(['id' => $orderId]);
            $order = $stmt->fetch();
            if (!$order || ($order['status'] ?? '') !== 'new') { $pdo->rollBack(); $_SESSION['staff_notice'] = ['type' => 'error', 'message' => 'Porosia nuk ekziston ose është mbyllur.']; redirectManagement(); }
            if ($action === 'cancel_product_order') {
                $stmt = $pdo->prepare('UPDATE product_orders SET status = :status, cashier_id = :cashier_id, completed_at = NOW() WHERE id = :id');
                $stmt->execute(['status' => 'cancelled', 'cashier_id' => (int) $user['id'], 'id' => $orderId]);
                $pdo->commit();
                $_SESSION['staff_notice'] = ['type' => 'success', 'message' => 'Porosia u anulua.'];
                redirectManagement();
            }
            $quantity = (int) $order['quantity'];
            if ((int) $order['stock_quantity'] < $quantity) { $pdo->rollBack(); $_SESSION['staff_notice'] = ['type' => 'error', 'message' => 'Stok i pamjaftueshëm.']; redirectManagement(); }
            $stmt = $pdo->prepare('INSERT INTO sales (product_id, cashier_id, quantity, unit_price) VALUES (:product_id,:cashier_id,:quantity,:unit_price)');
            $stmt->execute(['product_id' => (int) $order['product_id'], 'cashier_id' => (int) $user['id'], 'quantity' => $quantity, 'unit_price' => (float) $order['price']]);
            $stmt = $pdo->prepare('UPDATE products SET stock_quantity = stock_quantity - :quantity WHERE id = :product_id');
            $stmt->execute(['quantity' => $quantity, 'product_id' => (int) $order['product_id']]);
            $stmt = $pdo->prepare('UPDATE product_orders SET status = :status, cashier_id = :cashier_id, completed_at = NOW() WHERE id = :id');
            $stmt->execute(['status' => 'completed', 'cashier_id' => (int) $user['id'], 'id' => $orderId]);
            $pdo->commit();
            $_SESSION['staff_notice'] = ['type' => 'success', 'message' => 'Porosia u përfundua dhe stoku u ul.'];
        }
 
        if ($action === 'add_supplier') {
            requirePermissionForAction('suppliers', $user);
            $stmt = $pdo->prepare('INSERT INTO suppliers (name, contact_person, phone, email) VALUES (:name,:contact_person,:phone,:email)');
            $stmt->execute([
                'name'           => trim((string) $_POST['name']),
                'contact_person' => trim((string) $_POST['contact_person']) ?: null,
                'phone'          => trim((string) $_POST['phone']) ?: null,
                'email'          => trim((string) $_POST['email']) ?: null,
            ]);
            $_SESSION['staff_notice'] = ['type' => 'success', 'message' => 'Furnitori u shtua.'];
        }
 
    } catch (PDOException $exception) {
        if ($pdo instanceof PDO && $pdo->inTransaction()) { $pdo->rollBack(); }
        $_SESSION['staff_notice'] = ['type' => 'error', 'message' => 'Veprimi nuk u ruajt: ' . $exception->getMessage()];
    }
 
    redirectManagement();
}
 $clients      = fetchRows('clients', [], 'full_name ASC');
$pets         = fetchRows('pets', [], 'name ASC');
$appointments = fetchRows('appointments', [], 'appointment_at ASC', 30);
$products     = fetchRows('products', [], 'expiry_date ASC', 30);
$suppliers    = fetchRows('suppliers', [], 'name ASC');
$invoices     = fetchRows('invoices', [], 'created_at DESC', 20);
$sales        = fetchRows('sales', [], 'id DESC', 50);
$productOrders = fetchRows('product_orders', [], 'created_at DESC', 50);
$users        = fetchRows('users', [], 'full_name ASC');
$questions    = fetchRows('questions', [], 'created_at DESC', 20);
$medicalRecords = fetchRows('medical_records', [], 'id DESC', 100);
 
if (($user['role'] ?? '') === 'receptionist') {
    $linkedVetId     = (int) ($user['linked_vet_id'] ?? 0);
    $clients         = array_values(array_filter($clients, static fn (array $c): bool => (int) ($c['receptionist_id'] ?? 0) === (int) $user['id'] || (int) ($c['assigned_vet_id'] ?? 0) === $linkedVetId));
    $visibleClientIds = array_map(static fn (array $c): int => (int) $c['id'], $clients);
    $pets            = array_values(array_filter($pets, static fn (array $p): bool => (int) ($p['assigned_vet_id'] ?? 0) === $linkedVetId || in_array((int) ($p['client_id'] ?? 0), $visibleClientIds, true)));
    $appointments    = array_values(array_filter($appointments, static fn (array $a): bool => (int) ($a['receptionist_id'] ?? 0) === (int) $user['id'] || (int) ($a['assigned_vet_id'] ?? 0) === $linkedVetId));
}
 
if (($user['role'] ?? '') === 'veteriner') {
    $vetId           = (int) $user['id'];
    $clients         = array_values(array_filter($clients, static fn (array $c): bool => (int) ($c['assigned_vet_id'] ?? 0) === $vetId));
    $visibleClientIds = array_map(static fn (array $c): int => (int) $c['id'], $clients);
    $pets            = array_values(array_filter($pets, static fn (array $p): bool => (int) ($p['assigned_vet_id'] ?? 0) === $vetId || in_array((int) ($p['client_id'] ?? 0), $visibleClientIds, true)));
    $appointments    = array_values(array_filter($appointments, static fn (array $a): bool => (int) ($a['assigned_vet_id'] ?? 0) === $vetId));
    $medicalRecords  = array_values(array_filter($medicalRecords, static fn (array $r): bool => (int) ($r['vet_id'] ?? 0) === $vetId));
    $questions       = fetchRows('questions', [], 'created_at DESC', 20);
}
 $clientById  = [];
foreach ($clients as $c) { $clientById[(int) $c['id']] = $c; }
 
$petById = [];
foreach ($pets as $p) { $petById[(int) $p['id']] = $p; }
 
$productById = [];
foreach ($products as $p) { $productById[(int) $p['id']] = $p; }
 
$userById = [];
foreach ($users as $u) { $userById[(int) $u['id']] = $u; }
 
$recordsByPet = [];
foreach ($medicalRecords as $r) { $recordsByPet[(int) $r['pet_id']][] = $r; }
 
$petsByClient = [];
foreach ($pets as $pet) {
    $cid = (int) ($pet['client_id'] ?? 0);
    if ($cid <= 0) continue;
    $age = '-';
    if (!empty($pet['birthdate'])) {
        $bd  = new DateTime((string) $pet['birthdate']);
        $yrs = $bd->diff(new DateTime())->y;
        $age = $yrs > 0 ? $yrs . ' vjeç' : 'më pak se 1 vjeç';
    }
    $petsByClient[$cid][] = [
        'name'      => (string) ($pet['name'] ?? ''),
        'species'   => (string) ($pet['species'] ?? ''),
        'breed'     => (string) ($pet['breed'] ?? ''),
        'gender'    => (string) ($pet['gender'] ?? ''),
        'birthdate' => (string) ($pet['birthdate'] ?? ''),
        'age'       => $age,
    ];
}
 
$salesByProduct = [];
foreach ($sales as $s) {
    $pid = (int) $s['product_id'];
    $salesByProduct[$pid] = ($salesByProduct[$pid] ?? 0) + (int) $s['quantity'];
}
arsort($salesByProduct);
 
$vets             = array_values(array_filter($users, static fn (array $u): bool => $u['role'] === 'veteriner'));
$expiringProducts = array_values(array_filter($products, static function (array $p): bool {
    return !empty($p['expiry_date']) && strtotime($p['expiry_date']) <= strtotime('+30 days');
}));
$todayAppointments = array_values(array_filter($appointments, static function (array $a): bool {
    $at = $a['appointment_at'] ?? '';
    return $at !== '' ? date('Y-m-d', strtotime($at)) === date('Y-m-d') : date('Y-m-d', strtotime($a['created_at'] ?? 'now')) === date('Y-m-d');
}));
$newWebRequests   = array_values(array_filter($appointments, static fn (array $a): bool => ($a['status'] ?? '') === 'new'));
$newProductOrders = array_values(array_filter($productOrders, static fn (array $o): bool => ($o['status'] ?? '') === 'new'));
$newQuestions     = array_values(array_filter($questions, static fn (array $q): bool => ($q['status'] ?? 'new') === 'new'));
$tomorrowVetAppointments = array_values(array_filter($appointments, static function (array $a): bool {
    $at = $a['appointment_at'] ?? '';
    return $at !== '' && date('Y-m-d', strtotime($at)) === date('Y-m-d', strtotime('+1 day'));
}));
 
$upcomingVaccines = [];
foreach ($medicalRecords as $r) {
    if (!empty($r['next_vaccine_date']) && strtotime($r['next_vaccine_date']) <= strtotime('+7 days') && strtotime($r['next_vaccine_date']) >= strtotime('today')) {
        $pet = $petById[(int) ($r['pet_id'] ?? 0)] ?? null;
        if ($pet) {
            $upcomingVaccines[] = ['pet_name' => $pet['name'], 'date' => $r['next_vaccine_date']];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="sq">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>PutraCare | Management</title>
    <link rel="stylesheet" href="styles.css" />
    <link rel="stylesheet" href="management_styles.css" />
  </head>
  <body >
    <header class="site-header">
      <nav class="nav" aria-label="Staff navigation">
        <a class="logo" href="management.php"><span class="logo__icon" aria-hidden="true">🩺</span>PutraCare Staff</a>
        <ul class="nav__menu is-open-desktop">
          <li><a href="index.php">Webfaqja</a></li>
          <li><a href="setup_check.php">DB Check</a></li>
          <li><a href="staff_logout.php">Dil</a></li>
        </ul>
      </nav>
    </header>
 
    <main class="management-page">
      <section class="management-hero">
        <div>
          <p class="eyebrow">Paneli i klinikës</p>
          <h1>Mirë se erdhe, <?= e($user['full_name']) ?></h1>
          <p>Roli yt: <strong><?= e(roleLabel($user['role'])) ?></strong>. Shikon vetëm modulet që i lejon roli.</p>
          <?php if (($user['role'] ?? '') === 'veteriner'): ?>
            <p class="today-badge">Ke <strong><?= count($newQuestions) ?></strong> pyetje të reja nga webi.</p>
          <?php endif; ?>
        </div>
         <div class="reminder-card">
          <h2>🔔 Reminders</h2>
          <?php if (($user['role'] ?? '') === 'veteriner'): ?>
            <?php if (count($tomorrowVetAppointments) > 0): ?>
              <p>📅 Nesër ke <strong><?= count($tomorrowVetAppointments) ?></strong> Takime të planifikuara.</p>
            <?php else: ?>
              <p>📅 Nuk ke takime nesër.</p>
            <?php endif; ?>
            <?php if (count($todayAppointments) > 0): ?>
              <p>🩺 Sot ke <strong><?= count($todayAppointments) ?></strong> takime.</p>
            <?php endif; ?>
            <?php if (count($newQuestions) > 0): ?>
              <p>💬 Ke <strong><?= count($newQuestions) ?></strong> pyetje të reja nga webi.</p>
            <?php endif; ?>
            <?php if (count($upcomingVaccines) > 0): ?>
              <p><strong>💉 Vaksina të ardhshme (7 ditët e ardhshme):</strong></p>
              <ul class="mini-list">
                <?php foreach ($upcomingVaccines as $v): ?>
                  <li>🐾 <strong><?= e($v['pet_name']) ?></strong> — vaksinë më <?= e($v['date']) ?></li>
                <?php endforeach; ?>
              </ul>
            <?php else: ?>
              <p>💉 Asnjë vaksinë e planifikuar për 7 ditët e ardhshme.</p>
            <?php endif; ?>
          <?php endif; ?>
 
          <?php if (in_array($user['role'] ?? '', ['cashier', 'admin'], true)): ?>
            <?php if (count($expiringProducts) > 0): ?>
              <p>⚠️ <strong><?= count($expiringProducts) ?></strong> produkt/e skadojnë brenda 30 ditëve.</p>
            <?php else: ?>
              <p>✅ Asnjë produkt nuk skadon brenda 30 ditëve.</p>
            <?php endif; ?>
            <?php if (count($newProductOrders) > 0): ?>
              <p>🛒 <strong><?= count($newProductOrders) ?></strong> porosi presin konfirmim.</p>
            <?php endif; ?>
          <?php endif; ?>
 
          <?php if (($user['role'] ?? '') === 'receptionist'): ?>
            <?php if (count($todayAppointments) > 0): ?>
              <p>📋 Sot ke <strong><?= count($todayAppointments) ?></strong> takime për të menaxhuar.</p>
            <?php else: ?>
              <p>📋 Nuk ka takime sot.</p>
            <?php endif; ?>
            <?php if (count($newWebRequests) > 0): ?>
              <p>🌐 <strong><?= count($newWebRequests) ?></strong> kërkesa të reja nga webfaqja.</p>
            <?php endif; ?>
          <?php endif; ?>
 
          <?php if (($user['role'] ?? '') === 'admin'): ?>
            <p>👥 <strong><?= count($users) ?></strong> anëtarë stafi aktiv.</p>
            <p>📊 <strong><?= count($tomorrowVetAppointments) ?></strong> takime nesër.</p>
            <?php if (count($expiringProducts) > 0): ?>
              <p>⚠️ <strong><?= count($expiringProducts) ?></strong> produkt/e skadojnë brenda 30 ditëve.</p>
            <?php endif; ?>
          <?php endif; ?>
        </div>
      </section>
 
      <?php if ($flash): ?>
        <p class="form-status form-status--<?= e($flash['type']) ?>"><?= e($flash['message']) ?></p>
      <?php endif; ?>
       <section class="admin-panel password-panel">
        <h2>Ndrysho passwordin</h2>
        <p>Çdo pjesëtar stafi mund ta ndryshojë passwordin e vet nga këtu.</p>
        <form method="post" class="compact-form compact-form--inline">
          <input type="hidden" name="action" value="change_password" />
          <input name="current_password" type="password" placeholder="Password aktual" required />
          <input name="new_password" type="password" placeholder="Password i ri" minlength="8" required />
          <input name="confirm_password" type="password" placeholder="Konfirmo passwordin" minlength="8" required />
          <button class="button button--primary" type="submit">Ndrysho</button>
        </form>
      </section>
      <section class="dashboard-grid">
 
        <?php if (canAccess('clients', $user)): ?>
          <article class="admin-panel">
            <h2>Klientët</h2>
            <form method="post" class="compact-form">
              <input type="hidden" name="action" value="add_client" />
              <input name="full_name" placeholder="Emri dhe mbiemri i klientit" required />
              <input name="phone" placeholder="Numri i telefonit" required />
              <input name="email" type="email" placeholder="Adresa email" />
              <input name="address" placeholder="Adresa" />
              <hr style="border:none;border-top:1px solid var(--border);margin:0.5rem 0;" />
              <p style="font-size:0.85rem;font-weight:700;color:var(--muted);margin:0;">Kafsha e klientit (opsionale)</p>
              <input name="pet_name" placeholder="Emri i kafshës" />
              <select name="pet_species">
                <option value="">Lloji i kafshës</option>
                <option>Qen</option><option>Mace</option><option>Lepuj</option>
                <option>Zogj</option><option>Hamster</option><option>Breshkë</option>
                <option>Peshk</option><option>Tjetër</option>
              </select>
              <select name="pet_gender">
                <option value="">Gjinia</option>
                <option>Mashkull</option><option>Femër</option>
              </select>
              <input name="pet_breed" placeholder="Raca" />
              <label style="font-size:0.85rem;font-weight:700;color:var(--muted);">Mosha (datëlindja)
                <input name="pet_birthdate" type="date" />
              </label>
              <?php if (($user['role'] ?? '') !== 'receptionist'): ?>
                <select name="assigned_vet_id">
                  <option value="">Veteriner</option>
                   <?php foreach ($vets as $vet): ?>
                    <option value="<?= (int) $vet['id'] ?>"
                      <?= ($user['role'] === 'receptionist' && (int)($user['linked_vet_id'] ?? 0) === (int)$vet['id']) ? 'selected' : '' ?>>
                      <?= e($vet['full_name']) ?>
                  </option>
                   <?php endforeach; ?>
                 </select>
              <?php endif; ?>
              <button class="button button--primary" type="submit">Shto klient</button>
            </form>
            <ul class="mini-list" style="margin-top:1rem;">
              <?php foreach (array_slice($clients, 0, 6) as $client): ?>
                <li><?= e($client['full_name']) ?> · <?= e($client['phone']) ?></li>
              <?php endforeach; ?>
            </ul>
          </article>
        <?php endif; ?>
 
        <?php if (canAccess('pets', $user)): ?>
          <article class="admin-panel">
            <h2>Kafshët</h2>
            <form method="post" class="compact-form">
              <input type="hidden" name="action" value="add_pet" />
              <select name="client_id" required id="pet-client-select"
                      data-pets="<?= e(json_encode($petsByClient, JSON_UNESCAPED_UNICODE)) ?>">
                <option value="">Zgjidh klientin</option>
                <?php foreach ($clients as $client): ?>
                  <option value="<?= (int) $client['id'] ?>"><?= e($client['full_name']) ?></option>
                <?php endforeach; ?>
              </select>
              <div id="existing-pets-info" style="display:none;background:#eef8f4;border-radius:14px;padding:0.75rem;font-size:0.9rem;color:#0d5f4c;">
                <strong>Kafshët aktuale të klientit:</strong>
                <ul id="existing-pets-list" style="margin:0.4rem 0 0;padding-left:1.2rem;"></ul>
              </div>
              <input name="name" id="pet-name" placeholder="Emri i kafshës" required />
              <select name="species" id="pet-species">
                <option value="">Lloji i kafshës</option>
                <option>Qen</option><option>Mace</option><option>Lepuj</option>
                <option>Zogj</option><option>Hamster</option><option>Breshkë</option>
                <option>Peshk</option><option>Tjetër</option>
              </select>
              <input name="breed" id="pet-breed" placeholder="Raca" />
              <select name="gender" id="pet-gender">
                <option value="">Gjinia</option>
                <option>Mashkull</option><option>Femër</option>
              </select>
              <label style="font-size:0.85rem;font-weight:700;color:var(--muted);">Mosha (datëlindja)
                <input name="birthdate" id="pet-birthdate" type="date" />
              </label>
              <?php if (($user['role'] ?? '') !== 'receptionist'): ?>
                <select name="assigned_vet_id">
                  <option value="">Veterineri përgjegjës</option>
                  <?php foreach ($vets as $vet): ?>
                    <option value="<?= (int) $vet['id'] ?>"><?= e($vet['full_name']) ?> · <?= e($vet['team_label'] ?? '') ?></option>
                  <?php endforeach; ?>
                </select>
              <?php endif; ?>
              <textarea name="notes" placeholder="Shënime"></textarea>
              <button class="button button--primary" type="submit">Shto kafshë</button>
            </form>
          </article>
        <?php endif; ?>
 
        <?php if (canAccess('appointments', $user)): ?>
          <article class="admin-panel">
            <h2>Oraret e Takimeve</h2>
 
            <?php if ($newWebRequests !== []): ?>
              <div class="request-alert">
                <strong>⚠️ Kërkesa nga webfaqja — presin konfirmim:</strong>
                <?php foreach (array_slice($newWebRequests, 0, 5) as $req): ?>
                  <div style="margin-top:0.75rem;padding:0.75rem;background:white;border-radius:12px;border:1px solid var(--border);">
                    <strong><?= e($req['name']) ?></strong> · <?= e($req['pet_type']) ?><br/>
                    <small>📞 <?= e($req['contact']) ?> · <?= e($req['appointment_at'] ?? 'pa orar') ?></small><br/>
                    <?php if (!empty($req['message'])): ?>
                      <small style="color:var(--muted);"><?= e($req['message']) ?></small><br/>
                    <?php endif; ?>
                    <div style="display:flex;gap:0.5rem;margin-top:0.5rem;flex-wrap:wrap;">
                      <form method="post" style="display:inline;">
                        <input type="hidden" name="action" value="approve_appointment" />
                        <input type="hidden" name="appointment_id" value="<?= (int) $req['id'] ?>" />
                        <button class="button button--primary" type="submit" style="font-size:0.82rem;padding:0.4rem 0.9rem;">✓ Aprovo</button>
                      </form>
                      <form method="post" style="display:inline;" onsubmit="return confirmCancel(this);">
                        <input type="hidden" name="action" value="cancel_appointment" />
                        <input type="hidden" name="appointment_id" value="<?= (int) $req['id'] ?>" />
                        <input name="suggested_time" placeholder="Orar alternativ p.sh. 2026-06-10 10:00" style="border:1px solid var(--border);border-radius:8px;padding:0.35rem 0.65rem;font-size:0.82rem;width:220px;" />
                        <button class="button button--secondary" type="submit" style="font-size:0.82rem;padding:0.4rem 0.9rem;">✕ Anulo</button>
                      </form>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
 
            <form method="post" class="compact-form" style="margin-top:1rem;">
              <input type="hidden" name="action" value="add_appointment" />
              <input name="name" placeholder="Emri i klientit" required />
              <input name="contact" placeholder="Kontakt" required />
              <input name="pet_type" placeholder="Lloji i kafshës" required />
              <select name="pet_id">
                <option value="">Kafshë ekzistuese (opsionale)</option>
                <?php foreach ($pets as $pet): ?>
                  <option value="<?= (int) $pet['id'] ?>"><?= e($pet['name']) ?> · <?= e($pet['species']) ?></option>
                <?php endforeach; ?>
              </select>
              <select name="assigned_vet_id">
                <option value="">Veteriner</option>
                <?php foreach ($vets as $vet): ?>
                  <option value="<?= (int) $vet['id'] ?>"><?= e($vet['full_name']) ?></option>
                <?php endforeach; ?>
              </select>
              <input name="appointment_at" type="datetime-local" required />
              <input name="reason" placeholder="Arsyeja" />
              <textarea name="message" placeholder="Detaje"></textarea>
              <button class="button button--primary" type="submit">Cakto orarin e takimit</button>
            </form>
 
            <ul class="mini-list" style="margin-top:1rem;">
              <?php foreach (array_slice($appointments, 0, 8) as $appointment): ?>
                <?php $isDone = ($appointment['status'] ?? '') === 'completed'; ?>
                <li style="<?= $isDone ? 'opacity:0.6;' : '' ?>">
                  <?php if ($isDone): ?><span style="color:#147d64;font-weight:900;">✓</span> <?php endif; ?>
                  <?= e($appointment['name']) ?> · <?= e($appointment['pet_type']) ?> · <?= e($appointment['appointment_at'] ?? 'pa orar') ?>
                  <?php if (!$isDone): ?>
                    <form method="post" style="display:inline;margin-left:0.5rem;">
                      <input type="hidden" name="action" value="complete_appointment" />
                      <input type="hidden" name="appointment_id" value="<?= (int) $appointment['id'] ?>" />
                      <button class="button button--secondary" type="submit" style="font-size:0.78rem;padding:0.25rem 0.65rem;">✓ Kryer</button>
                    </form>
                  <?php endif; ?>
                </li>
              <?php endforeach; ?>
            </ul>
          </article>
        <?php endif; ?>
 
        <?php if (canAccess('medical', $user)): ?>
          <article class="admin-panel">
            <h2>Kartela mjekësore</h2>
            <form method="post" class="compact-form">
              <input type="hidden" name="action" value="add_medical_record" />
              <label style="font-size:0.85rem;font-weight:700;color:var(--muted);">Data e vizitës
                <input name="visit_date" type="date" value="<?= e(date('Y-m-d')) ?>" required />
              </label>
              <select name="pet_id" required>
                <option value="">Zgjidh kafshën</option>
                <?php foreach ($pets as $pet): ?>
                  <option value="<?= (int) $pet['id'] ?>"><?= e($pet['name']) ?> · <?= e($pet['species']) ?><?= !empty($pet['breed']) ? ' · ' . e($pet['breed']) : '' ?></option>
                <?php endforeach; ?>
              </select>
              <textarea name="diagnosis" placeholder="Diagnoza" rows="2" required></textarea>
              <textarea name="treatment" placeholder="Trajtimi / Mjekimi" rows="2" required></textarea>
              <textarea name="prescription" placeholder="Receta (barna, doza)" rows="2"></textarea>
              <label style="font-size:0.85rem;font-weight:700;color:var(--muted);">Data e vaksinës së ardhshme
                <input name="next_vaccine_date" type="date" />
              </label>
              <textarea name="notes" placeholder="Shënime shtesë" rows="2"></textarea>
              <button class="button button--primary" type="submit">Ruaj kartelën</button>
            </form>
 
          </article>
        <?php endif; ?>
 
        <?php if (canAccess('medical', $user)): ?>
          <article class="admin-panel admin-panel--wide" style="padding:26px 26px 22px;">
            <h2>🐾 Pacientët e mi</h2>
            <div class="patient-grid">
              <?php foreach (array_slice($pets, 0, 6) as $pet): ?>
                <?php
                  $owner = $clientById[(int) $pet['client_id']] ?? null;
                  $sp = mb_strtolower($pet['species'] ?? '');
                  $isMace = str_contains($sp, 'mac') || str_contains($sp, 'cat');
                  $badgeClass = $isMace ? 'badge-mace' : 'badge-qen';
                  $badgeLabel = mb_strtoupper($pet['species'] ?? 'QEN');
                ?>
                <article class="patient-card">
                  <?php if (!empty($pet['photo_url']) && file_exists(__DIR__ . '/' . $pet['photo_url'])): ?>
                    <img src="<?= e($pet['photo_url']) ?>?v=<?= filemtime(__DIR__ . '/' . $pet['photo_url']) ?>"
                         alt="Foto e <?= e($pet['name']) ?>" />
                  <?php else: ?>
                    <div class="patient-card__placeholder"><?= $isMace ? '🐱' : '🐶' ?></div>
                  <?php endif; ?>
 
                  <form method="post" action="upload_pet_photo.php" enctype="multipart/form-data">
                    <input type="hidden" name="pet_id" value="<?= (int) $pet['id'] ?>" />
                    <input type="file" name="pet_photo" accept="image/jpeg,image/png,image/webp"
                           onchange="this.form.submit()" />
                    <span style="font-size:0.72rem;color:var(--muted);">📷 Ngarko foto</span>
                  </form>
 
                  <strong><?= e($pet['name']) ?></strong>
                  <span class="pat-species-badge <?= $badgeClass ?>"><?= e($badgeLabel) ?></span>
                  <?php if (!empty($pet['breed'])): ?>
                    <span><span class="lbl">RACA</span><?= e($pet['breed']) ?></span>
                  <?php endif; ?>
                  <?php if (!empty($pet['gender'])): ?>
                    <span><span class="lbl">GJINIA</span><?= e($pet['gender']) ?></span>
                  <?php endif; ?>
                  <span><span class="lbl">PRONARI</span><?= e($owner['full_name'] ?? 'Pa pronar') ?></span>
                  <span><span class="lbl">TEL</span><?= e($owner['phone'] ?? '-') ?></span>
                  <?php if (!empty($recordsByPet[(int) $pet['id']])): ?>
                    <ul>
                      <?php foreach (array_slice($recordsByPet[(int) $pet['id']], 0, 2) as $rec): ?>
                        <li><?= e($rec['visit_date'] ?? '') ?> · <?= e($rec['diagnosis']) ?></li>
                      <?php endforeach; ?>
                    </ul>
                  <?php endif; ?>
                </article>
              <?php endforeach; ?>
            </div>
          </article>
        <?php endif; ?>
 
        <?php if (canAccess('payments', $user)): ?>
          <article class="admin-panel">
            <h2>Pagesa dhe fatura</h2>
            <form method="post" class="compact-form">
              <input type="hidden" name="action" value="add_invoice" />
              <select name="client_id">
                <option value="">Klient</option>
                <?php foreach ($clients as $client): ?>
                  <option value="<?= (int) $client['id'] ?>"><?= e($client['full_name']) ?></option>
                <?php endforeach; ?>
              </select>
              <input name="total_amount" type="number" step="0.01" placeholder="Totali (Lek)" required />
              <input name="paid_amount" type="number" step="0.01" placeholder="Paguar (Lek)" required />
              <select name="payment_method">
                <option value="cash">Cash</option>
                <option value="card">Kartë</option>
                <option value="transfer">Transfer</option>
              </select>
              <select name="status">
                <option value="paid">Paguar</option>
                <option value="unpaid">Pa paguar</option>
                <option value="partial">Pjesërisht</option>
              </select>
              <textarea name="notes" placeholder="Shënime"></textarea>
              <button class="button button--primary" type="submit">Ruaj faturën</button>
            </form>
 
             <h3 style="margin-top:1rem;">Faturat e ruajtura</h3>
                 <ul class="invoice-list">
                   <?php foreach (array_slice($invoices, 0, 10) as $invoice): ?>
               <?php
                  $client = $clientById[(int)($invoice['client_id'] ?? 0)] ?? null;

                  $methodLabel = [
                   'cash' => 'Cash',
                    'card' => 'Kartë',
                    'transfer' => 'Transfer bankare',
          ][$invoice['payment_method'] ?? ''] ?? ($invoice['payment_method'] ?? '-');

          $statusLabel = [
            'paid' => 'Paguar',
            'unpaid' => 'Pa paguar',
            'partial' => 'Pjesërisht',
          ][$invoice['status'] ?? ''] ?? ($invoice['status'] ?? '-');
        ?>

        <li class="invoice-item">
          <strong>
            <?= e($client['full_name'] ?? 'Pa klient') ?>
          </strong>

          <span>
            Totali:
            <b><?= number_format((float)$invoice['total_amount'], 0) ?> Lek</b>
          </span>

          <span>
            Paguar:
            <b><?= number_format((float)$invoice['paid_amount'], 0) ?> Lek</b>
          </span>

          <span>
            Mënyra:
            <b><?= e($methodLabel) ?></b>
          </span>

          <span>
            Statusi:
            <b><?= e($statusLabel) ?></b>
          </span>

          <?php if (!empty($invoice['notes'])): ?>
            <small>
              Shënim: <?= e($invoice['notes']) ?>
            </small>
          <?php endif; ?>

          <?php if (!empty($invoice['created_at'])): ?>
            <small>
              Data: <?= e($invoice['created_at']) ?>
            </small>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
            <h3 style="margin-top:1rem;">Shitje produkti</h3>
            <form method="post" class="compact-form">
              <input type="hidden" name="action" value="record_sale" />
              <select name="product_id" required>
                <option value="">Zgjidh produktin</option>
                <?php foreach ($products as $product): ?>
                  <option value="<?= (int) $product['id'] ?>"><?= e($product['name']) ?> · stok <?= (int) $product['stock_quantity'] ?></option>
                <?php endforeach; ?>
              </select>
              <input name="quantity" type="number" min="1" placeholder="Sasia" required />
              <input name="unit_price" type="number" step="0.01" placeholder="Çmimi/njësi" required />
              <button class="button button--primary" type="submit">Ruaj shitjen</button>
            </form>
             <h3 style="margin-top:1rem;">Shitjet e ruajtura</h3>

<ul class="sale-list">
  <?php foreach (array_slice($sales, 0, 10) as $sale): ?>
    <?php
      $product = $productById[(int)($sale['product_id'] ?? 0)] ?? null;
      $quantity = (int)($sale['quantity'] ?? 0);
      $unitPrice = (float)($sale['unit_price'] ?? 0);
      $totalSale = $quantity * $unitPrice;
    ?>

    <li class="sale-item">
      <strong><?= e($product['name'] ?? 'Produkt i panjohur') ?></strong>

      <span>Sasia: <b><?= $quantity ?></b></span>

      <span>Çmimi/njësi: <b><?= number_format($unitPrice, 0) ?> Lek</b></span>

      <span>Totali: <b><?= number_format($totalSale, 0) ?> Lek</b></span>

      <?php if (!empty($sale['created_at'])): ?>
        <small>Data: <?= e($sale['created_at']) ?></small>
      <?php endif; ?>
    </li>

  <?php endforeach; ?>
</ul>
            <?php if ($newProductOrders !== []): ?>
              <h3 style="margin-top:1rem;">Porosi nga webfaqja</h3>
              <div class="order-list">
                <?php foreach ($newProductOrders as $order): ?>
                  <?php $orderedProduct = $productById[(int) $order['product_id']] ?? null; ?>
                  <article class="order-card">
                    <strong><?= e($order['customer_name']) ?></strong>
                    <span><?= e($order['contact']) ?><?= !empty($order['pet_type']) ? ' · ' . e($order['pet_type']) : '' ?></span>
                    <span><?= e($orderedProduct['name'] ?? 'Produkt') ?> · sasia <?= (int) $order['quantity'] ?> · <?= number_format((float) $order['total_amount'], 0) ?> Lek</span>
                    <div class="order-card__actions">
                      <form method="post">
                        <input type="hidden" name="action" value="complete_product_order" />
                        <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>" />
                        <button class="button button--primary" type="submit">✓ Përfundo</button>
                      </form>
                      <form method="post">
                        <input type="hidden" name="action" value="cancel_product_order" />
                        <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>" />
                        <button class="button button--secondary" type="submit">✕ Anulo</button>
                      </form>
                    </div>
                  </article>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
 
          </article>
        <?php endif; ?>
 
        <?php if (canAccess('products', $user)): ?>
          <article class="admin-panel">
            <h2>Produkte dhe stok</h2>
            <form method="post" class="compact-form">
              <input type="hidden" name="action" value="add_product" />
              <input name="name" placeholder="Emri i produktit" required />
              <input name="category" placeholder="Kategori" required />
              <input name="sku" placeholder="SKU" />
              <input name="stock_quantity" type="number" placeholder="Sasia" required />
              <input name="price" type="number" step="0.01" placeholder="Çmimi (Lek)" required />
              <label style="font-size:0.85rem;font-weight:700;color:var(--muted);">Data e blerjes<input name="purchase_date" type="date" /></label>
              <label style="font-size:0.85rem;font-weight:700;color:var(--muted);">Data e skadencës<input name="expiry_date" type="date" /></label>
              <select name="supplier_id">
                <option value="">Furnitor</option>
                <?php foreach ($suppliers as $supplier): ?>
                  <option value="<?= (int) $supplier['id'] ?>"><?= e($supplier['name']) ?></option>
                <?php endforeach; ?>
              </select>
              <button class="button button--primary" type="submit">Shto produkt</button>
            </form>
            <div class="inventory-summary" style="margin-top:1rem;">
              <span>Pak stok (≤5): <?= count(array_filter($products, static fn (array $p): bool => (int) $p['stock_quantity'] <= 5)) ?></span>
              <span>Tepricë (≥50): <?= count(array_filter($products, static fn (array $p): bool => (int) $p['stock_quantity'] >= 50)) ?></span>
              <span>Skadojnë: <?= count($expiringProducts) ?></span>
            </div>
            <ul class="mini-list" style="margin-top:0.75rem;">
              <?php foreach (array_slice($products, 0, 8) as $product): ?>
                <li><?= e($product['name']) ?> · stok <?= (int) $product['stock_quantity'] ?> · skadon <?= e($product['expiry_date'] ?? '-') ?></li>
              <?php endforeach; ?>
            </ul>
          </article>
        <?php endif; ?>
 
<?php if (canAccess('questions', $user)): ?>
<article class="admin-panel admin-panel--wide questions-panel">

  <div class="questions-title">
    <h2>Pyetjet nga Webi</h2>
  </div>

  <?php if (!$questions): ?>

    <p class="empty-questions">
      Nuk ka ende pyetje të dërguara nga webfaqja.
    </p>

  <?php else: ?>

    <div class="questions-list">

      <?php foreach ($questions as $question): ?>
        <?php
          $initials = strtoupper(mb_substr(trim((string)($question['name'] ?? 'K')), 0, 1));
          $contact  = trim((string)($question['email'] ?? ''));
          $digits   = preg_replace('/\D+/', '', $contact);
          $isNew    = ($question['status'] ?? 'new') === 'new';
          $animal   = trim((string)($question['animal_type'] ?? ''));
        ?>

        <div class="question-card-ui">

          <div class="question-avatar-ui">
            <?= htmlspecialchars($initials, ENT_QUOTES, 'UTF-8') ?>
          </div>

          <div class="question-info-ui">

            <div class="question-meta-ui">
              <span class="question-calendar">▣</span>

              <span class="question-name-ui">
                <?= htmlspecialchars($question['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>
              </span>

              <?php if (!empty($question['created_at'])): ?>
                <span class="question-date-ui">
                  <?= htmlspecialchars($question['created_at'], ENT_QUOTES, 'UTF-8') ?>
                </span>
              <?php endif; ?>

              <?php if ($isNew): ?>
                <span class="question-status-ui">E RE</span>
              <?php else: ?>
                <span class="question-status-ui answered">U PËRGJIGJ</span>
              <?php endif; ?>

              <?php if ($animal !== ''): ?>
                <span class="question-animal-ui">
                  <?= htmlspecialchars($animal, ENT_QUOTES, 'UTF-8') ?>
                </span>
              <?php endif; ?>
            </div>

            <div class="question-text-ui">
              <?= htmlspecialchars($question['question'] ?? '', ENT_QUOTES, 'UTF-8') ?>
            </div>

            <div class="question-contact-ui">

              <?php if ($digits !== ''): ?>
                <a href="tel:<?= htmlspecialchars($contact, ENT_QUOTES, 'UTF-8') ?>">
                  📞 Telefonatë
                </a>

                <a href="https://wa.me/<?= htmlspecialchars($digits, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">
                  💬 WhatsApp
                </a>
              <?php endif; ?>

              <?php if (filter_var($contact, FILTER_VALIDATE_EMAIL)): ?>
                <a href="mailto:<?= htmlspecialchars($contact, ENT_QUOTES, 'UTF-8') ?>">
                  ✉️ Email
                </a>
              <?php endif; ?>

            </div>

            <div class="question-line-ui"></div>

            <button
              class="reply-btn-ui"
              onclick="window.location.href='mailto:<?= htmlspecialchars($contact, ENT_QUOTES, 'UTF-8') ?>'">
              🔍 Përgjigju
            </button>

          </div>

        </div>

      <?php endforeach; ?>

    </div>

  <?php endif; ?>

</article>
<?php endif; ?> 

<?php if (canAccess('suppliers', $user)): ?>
          <article class="admin-panel">
            <h2>Furnitorët</h2>
            <form method="post" class="compact-form">
              <input type="hidden" name="action" value="add_supplier" />
              <input name="name" placeholder="Emri i furnitorit" required />
              <input name="contact_person" placeholder="Person kontakti" />
              <input name="phone" placeholder="Telefon" />
              <input name="email" type="email" placeholder="Email" />
              <button class="button button--primary" type="submit">Shto furnitor</button>
            </form>
          </article>
        <?php endif; ?>
 
        <?php if (canAccess('reports', $user)): ?>
          <article class="admin-panel admin-panel--wide">
            <h2>Raporte</h2>
            <div class="report-grid">
              <span><strong><?= count($clients) ?></strong> klientë</span>
              <span><strong><?= count($pets) ?></strong> kafshë</span>
              <span><strong><?= count($appointments) ?></strong> orare takimesh</span>
              <span><strong><?= count($products) ?></strong> produkte</span>
              <span><strong><?= count($questions) ?></strong> pyetje</span>
            </div>
          </article>
        <?php endif; ?>
      </section>
    </main>
 
    <script>
    (function () {
      var sel     = document.getElementById('pet-client-select');
      if (!sel) return;
      var allPets = JSON.parse(sel.dataset.pets || '{}');
      var infoBox = document.getElementById('existing-pets-info');
      var listEl  = document.getElementById('existing-pets-list');
      var nameIn  = document.getElementById('pet-name');
      var specIn  = document.getElementById('pet-species');
      var breedIn = document.getElementById('pet-breed');
      var genIn   = document.getElementById('pet-gender');
      var bdIn    = document.getElementById('pet-birthdate');
 
      sel.addEventListener('change', function () {
        var cid  = parseInt(this.value, 10);
        var pets = allPets[cid] || [];
        listEl.innerHTML = '';
        if (pets.length > 0) {
          pets.forEach(function (p, i) {
            var li  = document.createElement('li');
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.style.cssText = 'background:none;border:none;cursor:pointer;color:var(--primary);font-weight:700;padding:0;text-align:left;';
            var parts = [p.name, p.species, p.breed, p.gender, p.age].filter(Boolean);
            btn.textContent = '▶ ' + parts.join(' · ');
            btn.addEventListener('click', function () {
              if (nameIn)  nameIn.value  = p.name    || '';
              if (breedIn) breedIn.value = p.breed   || '';
              if (bdIn)    bdIn.value    = p.birthdate || '';
              if (specIn) { for (var o of specIn.options) { if (o.value === p.species) { specIn.value = p.species; break; } } }
              if (genIn)  { for (var o of genIn.options)  { if (o.value === p.gender)  { genIn.value  = p.gender;  break; } } }
            });
            li.appendChild(btn);
            listEl.appendChild(li);
          });
          infoBox.style.display = 'block';
        } else {
          infoBox.style.display = 'none';
        }
      });
    })();
 
    function confirmCancel(form) {
      return confirm('A jeni i sigurt që dëshironi të anuloni këtë takim? Klienti do të njoftohet me email.');
    }
    </script>
    <script src="script.js"></script>
  </body>
</html>