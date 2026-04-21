<?php
// connect.php — PostgreSQL + PDO

$host   = 'localhost';
$port   = '5432';
$dbname = 'music_instrument';           // ← Sửa thành tên database thực tế
$user   = 'postgres';
$pass   = '181205';                   // ← Điền đúng mật khẩu của user postgres (nếu có)

try {
    $pdo = new PDO(
        "pgsql:host=$host;port=$port;dbname=$dbname;options='--client_encoding=UTF8'",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die("❌ Kết nối PostgreSQL thất bại: " . $e->getMessage());
}
?>