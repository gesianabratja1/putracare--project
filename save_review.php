<?php

declare(strict_types=1);

session_start();
require __DIR__ . '/db.php';


function ensureReviewsTable(PDO $pdo): void
{
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS reviews (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            customer_name VARCHAR(100) NOT NULL,
            rating TINYINT UNSIGNED NOT NULL,
            review_text TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX reviews_created_idx (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php#reviews');
    exit;
}

$customerName = trim((string) ($_POST['customer_name'] ?? ''));
$rating = (int) ($_POST['rating'] ?? 0);
$reviewText = trim((string) ($_POST['review_text'] ?? ''));

if ($customerName === '' || $reviewText === '' || $rating < 1 || $rating > 5) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Plotëso emrin, zgjidh 1-5 yje dhe shkruaj review-n.',
    ];
    header('Location: index.php#reviews');
    exit;
}

$pdo = getPdo();

if (!$pdo instanceof PDO) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Review nuk u ruajt sepse nuk u lidhëm dot me databazën. Hap setup_check.php për kontroll.',
    ];
    header('Location: index.php#reviews');
    exit;
}

try {
    ensureReviewsTable($pdo);

    $statement = $pdo->prepare(
        'INSERT INTO reviews (customer_name, rating, review_text) VALUES (:customer_name, :rating, :review_text)'
    );
    $statement->execute([
        'customer_name' => substr($customerName, 0, 100),
        'rating' => $rating,
        'review_text' => substr($reviewText, 0, 1200),
    ]);

    $_SESSION['latest_review'] = [
        'customer_name' => substr($customerName, 0, 100),
        'rating' => $rating,
        'review_text' => substr($reviewText, 0, 1200),
        'created_at' => date('Y-m-d H:i:s'),
    ];

    $_SESSION['flash'] = [
        'type' => 'success',
        'message' => 'Faleminderit! Review yt u ruajt dhe tani shfaqet te vlerësimet.',
    ];
} catch (PDOException $exception) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Review nuk u ruajt. Hap setup_check.php për kontroll ose importo schema.sql.',
    ];
}

header('Location: index.php#reviews');
exit;

