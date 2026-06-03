<?php

declare(strict_types=1);

session_start();
require __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php#pyetje');
    exit;
}

$name       = trim((string) ($_POST['name'] ?? ''));
$email      = trim((string) ($_POST['email'] ?? ''));
$animalType = trim((string) ($_POST['animal_type'] ?? ''));
$question   = trim((string) ($_POST['question'] ?? ''));

if ($name === '' || $animalType === '' || $question === '') {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Plotëso emrin, llojin e kafshës dhe pyetjen.'];
    header('Location: index.php#pyetje');
    exit;
}

$pdo = getPdo();

if ($pdo instanceof PDO) {
    try {
        $insertStatement = $pdo->prepare(
            'INSERT INTO questions (name, email, animal_type, question, target_vet_id) VALUES (:name, :email, :animal_type, :question, :target_vet_id)'
        );
        $insertStatement->execute([
            'name'          => $name,
            'email'         => $email ?: null,
            'animal_type'   => $animalType,
            'question'      => $question,
            'target_vet_id' => null,
        ]);

        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Pyetja u dërgua te veterinerët. Ekipi ynë do të përgjigjet sa më shpejt.'];
    } catch (PDOException) {
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Pyetja nuk u ruajt. Kontrollo databazën te setup_check.php.'];
    }
} else {
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Nuk u lidhëm me databazën. Pyetja nuk u ruajt.'];
}

header('Location: index.php#pyetje');
exit;