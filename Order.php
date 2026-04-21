<?php
// Order.php — Fixed: PostgreSQL compatible, uses RETURNING id, saves user_id if logged in
session_start();

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: payout.php');
    exit();
}

require_once __DIR__ . '/connect.php';

$fullname = trim($_POST['fullname'] ?? '');
$phone    = trim($_POST['phone']    ?? '');
$address  = trim($_POST['address']  ?? '');

if ($fullname === '' || $phone === '' || $address === '') {
    $_SESSION['order_error'] = 'Vui lòng điền đầy đủ thông tin giao hàng!';
    header('Location: payout.php');
    exit();
}

$total   = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}

// Use session user_id if logged in, otherwise NULL
$userId = $_SESSION['user_id'] ?? null;

try {
    $pdo->beginTransaction();

    // PostgreSQL uses RETURNING to get the inserted row's id
    $stmt = $pdo->prepare("
        INSERT INTO orders (user_id, fullname, phone, address, total_price, status, created_at)
        VALUES (:user_id, :fullname, :phone, :address, :total, 'Chờ xử lý', NOW())
        RETURNING id
    ");
    $stmt->execute([
        ':user_id'  => $userId,
        ':fullname' => $fullname,
        ':phone'    => $phone,
        ':address'  => $address,
        ':total'    => $total,
    ]);

    $orderId = $stmt->fetchColumn();

    $itemStmt = $pdo->prepare("
        INSERT INTO order_items (order_id, product_name, price, quantity)
        VALUES (:order_id, :product_name, :price, :quantity)
    ");

    foreach ($_SESSION['cart'] as $item) {
        $itemStmt->execute([
            ':order_id'     => $orderId,
            ':product_name' => $item['name'],
            ':price'        => $item['price'],
            ':quantity'     => $item['quantity'],
        ]);
    }

    $pdo->commit();

    unset($_SESSION['cart']);
    $_SESSION['success_message'] = 'Đặt hàng thành công! Mã đơn hàng: #' . $orderId;

    header('Location: index.php');
    exit();

} catch (PDOException $e) {
    $pdo->rollBack();
    $_SESSION['order_error'] = 'Lỗi khi đặt hàng: ' . $e->getMessage();
    header('Location: payout.php');
    exit();
}
?>