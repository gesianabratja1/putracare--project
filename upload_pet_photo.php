<?php

declare(strict_types=1);

session_start();
require __DIR__ . '/auth.php';
require_once __DIR__ . '/db.php';

$user = requireStaff();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: management.php');
    exit;
}

$petId = (int) ($_POST['pet_id'] ?? 0);

if ($petId <= 0) {
    $_SESSION['staff_notice'] = ['type' => 'error', 'message' => 'Kafsha nuk u gjet.'];
    header('Location: management.php');
    exit;
}

if (empty($_FILES['pet_photo']) || $_FILES['pet_photo']['error'] !== UPLOAD_ERR_OK) {
    $_SESSION['staff_notice'] = ['type' => 'error', 'message' => 'Fotoja nuk u ngarkua. Provo sërish.'];
    header('Location: management.php');
    exit;
}

$allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
$fileType     = mime_content_type($_FILES['pet_photo']['tmp_name']);

if (!in_array($fileType, $allowedTypes, true)) {
    $_SESSION['staff_notice'] = ['type' => 'error', 'message' => 'Lloji i skedarit nuk lejohet. Përdor JPG, PNG ose WebP.'];
    header('Location: management.php');
    exit;
}

if ($_FILES['pet_photo']['size'] > 5 * 1024 * 1024) {
    $_SESSION['staff_notice'] = ['type' => 'error', 'message' => 'Fotoja është shumë e madhe. Maksimumi është 5MB.'];
    header('Location: management.php');
    exit;
}

$extension = match ($fileType) {
    'image/jpeg', 'image/jpg' => 'jpg',
    'image/png'               => 'png',
    'image/webp'              => 'webp',
    default                   => 'jpg',
};

$filename   = 'pet_' . $petId . '_' . time() . '.' . $extension;
$uploadDir  = __DIR__ . '/uploads/pets/';
$uploadPath = $uploadDir . $filename;

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

if (!move_uploaded_file($_FILES['pet_photo']['tmp_name'], $uploadPath)) {
    $_SESSION['staff_notice'] = ['type' => 'error', 'message' => 'Fotoja nuk u ruajt në server. Kontrollo lejet e folderit.'];
    header('Location: management.php');
    exit;
}

$photoUrl = 'uploads/pets/' . $filename;

$pdo = getPdo();
if ($pdo instanceof PDO) {
    // Fshi foton e vjetër nëse ekziston
    $stmt = $pdo->prepare('SELECT photo_url FROM pets WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $petId]);
    $old = $stmt->fetch();
    if ($old && !empty($old['photo_url'])) {
        $oldPath = __DIR__ . '/' . $old['photo_url'];
        if (file_exists($oldPath)) {
            @unlink($oldPath);
        }
    }

    $stmt = $pdo->prepare('UPDATE pets SET photo_url = :photo_url WHERE id = :id');
    $stmt->execute(['photo_url' => $photoUrl, 'id' => $petId]);
}

$_SESSION['staff_notice'] = ['type' => 'success', 'message' => 'Fotoja u ngarkua me sukses! 🐾'];
header('Location: management.php');
exit;