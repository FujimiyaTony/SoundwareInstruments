<?php
// login.php — Đăng nhập thường
session_start();

if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

$errors = [];
$old    = ['username' => ''];

// ===== XỬ LÝ ĐĂNG NHẬP =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $old['username'] = $username;

    if ($username === '') $errors[] = 'Vui lòng nhập tên đăng nhập.';
    if ($password === '') $errors[] = 'Vui lòng nhập mật khẩu.';

    if (empty($errors)) {
        require_once __DIR__ . '/connect.php';
        try {
            $stmt = $pdo->prepare(
                "SELECT id, username, email, password FROM users WHERE username = :u LIMIT 1"
            );
            $stmt->execute([':u' => $username]);
            $row = $stmt->fetch();

            if ($row && password_verify($password, $row['password'])) {
                session_regenerate_id(true); // 🔐 bảo mật session

                $_SESSION['user']    = $row['username'];
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['email']   = $row['email'];

                header('Location: index.php');
                exit();
            } else {
                $errors[] = 'Sai tài khoản hoặc mật khẩu!';
            }
        } catch (PDOException $e) {
            $errors[] = 'Lỗi kết nối DB!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Đăng nhập - New Music</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body {
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #000428, #004e92);
}

.login-box {
    background: #fff;
    width: 380px;
    padding: 35px 30px;
    border-radius: 12px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.2);
    text-align: center;
}

.login-box h1 {
    margin-bottom: 25px;
    font-size: 22px;
    color: #333;
    font-weight: 600;
}

.field {
    text-align: left;
    margin-bottom: 18px;
}

.field label {
    font-size: 13px;
    color: #666;
    margin-bottom: 6px;
    display: block;
}

.field input {
    width: 100%;
    padding: 10px 12px;
    border-radius: 6px;
    border: 1px solid #ddd;
    font-size: 14px;
    transition: 0.3s;
}

.field input:focus {
    border-color: #004e92;
    outline: none;
    box-shadow: 0 0 0 2px rgba(0,78,146,0.2);
}

.login-btn {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 8px;
    background: linear-gradient(135deg, #000428, #004e92);
    color: #fff;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}

.login-btn:hover {
    opacity: 0.9;
}

.errors {
    background: #ffecec;
    color: #d8000c;
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 15px;
    font-size: 13px;
    text-align: left;
}

.register-link {
    margin-top: 18px;
    font-size: 13px;
    color: #666;
}

.register-link a {
    color: #667eea;
    text-decoration: none;
    font-weight: 500;
}
</style>
</head>

<body>
<div class="login-box">
    <h1>Đăng nhập</h1>

    <?php if (!empty($errors)): ?>
        <div class="errors">
            <?php foreach ($errors as $err): ?>
                <div><?php echo htmlspecialchars($err); ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
        <div class="field">
            <label>Tên đăng nhập</label>
            <input type="text" name="username"
                   value="<?php echo htmlspecialchars($old['username']); ?>"
                   placeholder="Nhập tài khoản" required>
        </div>

        <div class="field">
            <label>Mật khẩu</label>
            <input type="password" name="password"
                   placeholder="Nhập mật khẩu" required>
        </div>

        <button type="submit" class="login-btn">ĐĂNG NHẬP</button>
    </form>

    <div class="register-link">
        Chưa có tài khoản? <a href="register.php">Đăng ký</a>
    </div>
</div>
</body>
</html>