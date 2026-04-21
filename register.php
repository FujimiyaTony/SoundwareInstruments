<?php
// register.php — Fixed: uses PDO (PostgreSQL), password_hash(), unified users table
session_start();

$errors  = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username         = trim($_POST['username']         ?? '');
    $email            = trim($_POST['email']            ?? '');
    $password         = $_POST['password']              ?? '';
    $confirm_password = $_POST['confirm_password']      ?? '';

    // Validation
    if ($username === '')                               $errors[] = 'Vui lòng nhập tên đăng ký.';
    if ($email === '')                                  $errors[] = 'Vui lòng nhập email.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))    $errors[] = 'Email không hợp lệ.';
    if ($password === '')                               $errors[] = 'Vui lòng nhập mật khẩu.';
    if ($confirm_password === '')                       $errors[] = 'Vui lòng nhập lại mật khẩu.';
    if ($password !== '' && $password !== $confirm_password) $errors[] = 'Mật khẩu nhập lại không khớp.';
    if (strlen($password) < 6)                         $errors[] = 'Mật khẩu phải có ít nhất 6 ký tự.';

    if (empty($errors)) {
        require_once __DIR__ . '/connect.php';

        try {
            // Check duplicate username
            $stmt = $pdo->prepare("SELECT 1 FROM users WHERE username = :u LIMIT 1");
            $stmt->execute([':u' => $username]);

            if ($stmt->fetchColumn()) {
                $errors[] = 'Tên đăng nhập đã tồn tại!';
            } else {
                // Hash password with bcrypt (safe)
                $hashed = password_hash($password, PASSWORD_BCRYPT);

                $insert = $pdo->prepare(
                'INSERT INTO users (username, "email", password) VALUES (:u, :e, :p)'
                );
                $insert->execute([':u' => $username, ':e' => $email, ':p' => $hashed]);

                $success = 'Đăng ký thành công! Bạn có thể đăng nhập ngay.';
            }
        } catch (PDOException $e) {
            $errors[] = 'Lỗi kết nối DB: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Đăng ký - New Music</title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #2e52f5, #8a21f3);
}
.container {
    background: #fff;
    width: 400px;
    padding: 35px;
    border-radius: 14px;
    box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    text-align: center;
}
h2 { margin-bottom: 25px; color: #333; }
input {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 14px;
    transition: 0.3s;
}
input:focus { outline: none; border-color: #667eea; }
button {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 8px;
    background: linear-gradient(90deg, #6848f5, #872ae4);
    color: white;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
    font-size: 14px;
}
button:hover { opacity: 0.9; }
.errors {
    background: #ffecec;
    color: #d8000c;
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 15px;
    font-size: 13px;
    text-align: left;
}
.success-msg {
    background: #eaffea;
    color: #1a7a1a;
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 15px;
    font-size: 13px;
}
.link { margin-top: 15px; }
.link a { text-decoration: none; color: #667eea; font-size: 14px; }
</style>
</head>
<body>
<div class="container">
    <h2>Đăng ký</h2>

    <?php if (!empty($errors)): ?>
        <div class="errors">
            <?php foreach ($errors as $e): ?>
                <div><?php echo htmlspecialchars($e); ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="success-msg"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <form method="post">
        <input type="text"     name="username"         placeholder="Nhập tên đăng ký" required>
        <input type="email"    name="email"            placeholder="Nhập email" required>
        <input type="password" name="password"         placeholder="Nhập mật khẩu (ít nhất 6 ký tự)" required>
        <input type="password" name="confirm_password" placeholder="Nhập lại mật khẩu" required>
        <button type="submit">ĐĂNG KÝ</button>
    </form>

    <div class="link">
        <a href="login.php">Đã có tài khoản? Đăng nhập</a>
    </div>
</div>
</body>
</html>