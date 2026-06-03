<?php

declare(strict_types=1);

session_start();
require __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php#kontakt');
    exit;
}

$name = trim((string) ($_POST['name'] ?? ''));
$contact = trim((string) ($_POST['contact'] ?? ''));
$petType = trim((string) ($_POST['pet_type'] ?? ''));
$assignedVetId = (int) ($_POST['assigned_vet_id'] ?? 0);
$appointmentAt = trim((string) ($_POST['appointment_at'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));

if ($name === '' || $contact === '' || $petType === '' || $assignedVetId <= 0 || $appointmentAt === '' || $message === '') {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Ju lutemi plotësoni emrin, kontaktin, llojin e kafshës, veterinerin, orarin dhe mesazhin.',
    ];
    header('Location: index.php#kontakt');
    exit;
}

if (mb_strlen($name) > 100 || mb_strlen($contact) > 150 || mb_strlen($petType) > 80 || mb_strlen($message) > 1000) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Disa fusha janë më të gjata se limiti i lejuar.',
    ];
    header('Location: index.php#kontakt');
    exit;
}

$appointmentTimestamp = strtotime($appointmentAt);

if ($appointmentTimestamp === false || $appointmentTimestamp < time()) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Zgjidh një datë dhe orar të vlefshëm në të ardhmen.',
    ];
    header('Location: index.php#kontakt');
    exit;
}

$pdo = getPdo();

if (!$pdo instanceof PDO) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Nuk u lidhëm dot me databazën. Hap setup_check.php për të parë çfarë mungon në MySQL.',
    ];
    header('Location: index.php#kontakt');
    exit;
}

try {
    $vetStatement = $pdo->prepare("SELECT id FROM users WHERE id = :id AND role = 'veteriner' AND is_active = 1 LIMIT 1");
    $vetStatement->execute(['id' => $assignedVetId]);

    if (!$vetStatement->fetch()) {
        $_SESSION['flash'] = [
            'type' => 'error',
            'message' => 'Veterineri i zgjedhur nuk është i vlefshëm.',
        ];
        header('Location: index.php#kontakt');
        exit;
    }

    $normalizedAppointmentAt = date('Y-m-d H:i:s', $appointmentTimestamp);
    $slotStatement = $pdo->prepare(
        "SELECT COUNT(*) FROM appointments WHERE assigned_vet_id = :assigned_vet_id AND appointment_at = :appointment_at AND status IN ('new', 'scheduled')"
    );
    $slotStatement->execute([
        'assigned_vet_id' => $assignedVetId,
        'appointment_at' => $normalizedAppointmentAt,
    ]);

    if ((int) $slotStatement->fetchColumn() > 0) {
        $_SESSION['flash'] = [
            'type' => 'error',
            'message' => 'Na vjen keq, për datën dhe orarin e kërkuar nuk kemi vende të lira. Zgjidh një orar tjetër ose telefono/WhatsApp klinikën.',
        ];
        header('Location: index.php#kontakt');
        exit;
    }

    $receptionStatement = $pdo->prepare(
        "SELECT id FROM users WHERE role = 'receptionist' AND linked_vet_id = :linked_vet_id AND is_active = 1 ORDER BY id ASC LIMIT 1"
    );
    $receptionStatement->execute(['linked_vet_id' => $assignedVetId]);
    $receptionistId = $receptionStatement->fetchColumn() ?: null;

    $statement = $pdo->prepare(
        'INSERT INTO appointments (name, contact, pet_type, appointment_at, message, assigned_vet_id, receptionist_id, status) VALUES (:name, :contact, :pet_type, :appointment_at, :message, :assigned_vet_id, :receptionist_id, :status)'
    );
    $statement->execute([
        'name' => $name,
        'contact' => $contact,
        'pet_type' => $petType,
        'appointment_at' => $normalizedAppointmentAt,
        'message' => $message,
        'assigned_vet_id' => $assignedVetId,
        'receptionist_id' => $receptionistId ?: null,
        'status' => 'new',
    ]);

    $_SESSION['flash'] = [
        'type' => 'success',
        'message' => 'Faleminderit! Kërkesa u regjistrua dhe iu shfaq recepsionistit përkatës për konfirmim.',
    ];
} catch (PDOException) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Kërkesa nuk u ruajt. Hap setup_check.php dhe sigurohu që tabela appointments ekziston.',
    ];
}

header('Location: index.php#kontakt');
exit;

