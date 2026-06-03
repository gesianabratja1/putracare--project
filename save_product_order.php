<?php

declare(strict_types=1);

session_start();
require __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php#petshop');
    exit;
}

$productId = (int) ($_POST['product_id'] ?? 0);
$customerName = trim((string) ($_POST['customer_name'] ?? ''));
$contact = trim((string) ($_POST['contact'] ?? ''));
$deliveryAddress = trim((string) ($_POST['delivery_address'] ?? ''));
$paymentMethod = (string) ($_POST['payment_method'] ?? 'cash_on_delivery');
$cardNumber = preg_replace('/\D+/', '', (string) ($_POST['card_number'] ?? ''));
$cardholderName = trim((string) ($_POST['cardholder_name'] ?? ''));
$cardExpiryMonth = (int) ($_POST['card_expiry_month'] ?? 0);
$cardExpiryYear = (int) ($_POST['card_expiry_year'] ?? 0);
$cardCvv = preg_replace('/\D+/', '', (string) ($_POST['card_cvv'] ?? ''));
$petType = trim((string) ($_POST['pet_type'] ?? ''));
$quantity = max(1, (int) ($_POST['quantity'] ?? 1));
$notes = trim((string) ($_POST['notes'] ?? ''));

if ($productId <= 0 || $customerName === '' || $contact === '' || $deliveryAddress === '') {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Ju lutemi zgjidhni produktin dhe plotësoni emrin, kontaktin dhe adresën e dorëzimit.',
    ];
    header('Location: index.php#petshop');
    exit;
}

if (mb_strlen($customerName) > 120 || mb_strlen($contact) > 150 || mb_strlen($deliveryAddress) > 255 || mb_strlen($cardholderName) > 120 || mb_strlen($petType) > 120 || mb_strlen($notes) > 500) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Disa fusha janë më të gjata se limiti i lejuar.',
    ];
    header('Location: index.php#petshop');
    exit;
}

if (!in_array($paymentMethod, ['cash_on_delivery', 'credit_card'], true)) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Zgjidh një mënyrë pagese të vlefshme.',
    ];
    header('Location: index.php#petshop');
    exit;
}

$cardLast4 = null;

if ($paymentMethod === 'credit_card') {
    $currentYear = (int) date('Y');
    $currentMonth = (int) date('n');
    $isExpired = $cardExpiryYear < $currentYear || ($cardExpiryYear === $currentYear && $cardExpiryMonth < $currentMonth);

    if (strlen($cardNumber) < 13 || strlen($cardNumber) > 19 || $cardholderName === '' || $cardExpiryMonth < 1 || $cardExpiryMonth > 12 || $cardExpiryYear < $currentYear || $isExpired || strlen($cardCvv) !== 3) {
        $_SESSION['flash'] = [
            'type' => 'error',
            'message' => 'Plotëso saktë të dhënat e kartës: numrin, emrin, skadencën dhe CVV me 3 shifra.',
        ];
        header('Location: index.php#petshop');
        exit;
    }

    $cardLast4 = substr($cardNumber, -4);
} else {
    $cardholderName = '';
    $cardExpiryMonth = 0;
    $cardExpiryYear = 0;
}

$pdo = getPdo();

if (!$pdo instanceof PDO) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Nuk u lidhëm dot me databazën. Porosia e produktit ruhet vetëm kur MySQL është gati.',
    ];
    header('Location: index.php#petshop');
    exit;
}

try {
    $statement = $pdo->prepare('SELECT id, name, stock_quantity, price FROM products WHERE id = :id LIMIT 1');
    $statement->execute(['id' => $productId]);
    $product = $statement->fetch();

    if (!$product) {
        $_SESSION['flash'] = [
            'type' => 'error',
            'message' => 'Produkti i zgjedhur nuk ekziston më në pet shop.',
        ];
        header('Location: index.php#petshop');
        exit;
    }

    if ((int) $product['stock_quantity'] < $quantity) {
        $_SESSION['flash'] = [
            'type' => 'error',
            'message' => 'Na vjen keq, nuk ka mjaftueshëm stok për këtë produkt. Zgjidh sasi më të vogël ose kontakto klinikën.',
        ];
        header('Location: index.php#petshop');
        exit;
    }

    $totalAmount = (float) $product['price'] * $quantity;
    $statement = $pdo->prepare(
        'INSERT INTO product_orders (product_id, customer_name, contact, delivery_address, payment_method, cardholder_name, card_last4, card_expiry_month, card_expiry_year, pet_type, quantity, total_amount, notes, status) VALUES (:product_id, :customer_name, :contact, :delivery_address, :payment_method, :cardholder_name, :card_last4, :card_expiry_month, :card_expiry_year, :pet_type, :quantity, :total_amount, :notes, :status)'
    );
    $statement->execute([
        'product_id' => $productId,
        'customer_name' => $customerName,
        'contact' => $contact,
        'delivery_address' => $deliveryAddress,
        'payment_method' => $paymentMethod,
        'cardholder_name' => $paymentMethod === 'credit_card' ? $cardholderName : null,
        'card_last4' => $cardLast4,
        'card_expiry_month' => $paymentMethod === 'credit_card' ? $cardExpiryMonth : null,
        'card_expiry_year' => $paymentMethod === 'credit_card' ? $cardExpiryYear : null,
        'pet_type' => $petType !== '' ? $petType : null,
        'quantity' => $quantity,
        'total_amount' => $totalAmount,
        'notes' => $notes !== '' ? $notes : null,
        'status' => 'new',
    ]);

    $_SESSION['flash'] = [
        'type' => 'success',
        'message' => 'Porosia për produktin “' . $product['name'] . '” u regjistrua dhe iu shfaq cashier-it/pet shop-it për konfirmim.',
    ];
} catch (PDOException) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'message' => 'Porosia nuk u ruajt. Hap setup_check.php dhe sigurohu që tabela product_orders ekziston.',
    ];
}

header('Location: index.php#petshop');
exit;


