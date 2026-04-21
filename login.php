<?php
// login.php — Đăng nhập thường + Google OAuth
session_start();

if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

$errors = [];
$old    = ['username' => ''];

// ===== GOOGLE OAUTH CONFIG =====
define('GOOGLE_CLIENT_ID',     '949809899490-2k3ue04vgdpe0eenir7hk2p2uanjbd84.apps.googleusercontent.com');
define('GOOGLE_CLIENT_SECRET', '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');
define('GOOGLE_REDIRECT_URI',  'http://localhost/google-callback.php');

$googleAuthUrl = 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query([
    'client_id'     => GOOGLE_CLIENT_ID,
    'redirect_uri'  => GOOGLE_REDIRECT_URI,
    'response_type' => 'code',
    'scope'         => 'openid email profile',
    'access_type'   => 'online',
    'prompt'        => 'select_account',
]);

// ===== XỬ LÝ ĐĂNG NHẬP THƯỜNG =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password']      ?? '';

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
                $_SESSION['user']    = $row['username'];
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['email']   = $row['email'];
                header('Location: index.php');
                exit();
            } else {
                $errors[] = 'Sai tài khoản hoặc mật khẩu!';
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
<title>Đăng nhập - New Music</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }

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

.login-box h1 { margin-bottom: 25px; font-size: 22px; color: #333; font-weight: 600; }

.field { text-align: left; margin-bottom: 18px; }
.field label { font-size: 13px; color: #666; margin-bottom: 6px; display: block; }
.field input {
    width: 100%; padding: 10px 12px;
    border-radius: 6px; border: 1px solid #ddd;
    font-size: 14px; transition: 0.3s;
}
.field input:focus { border-color: #004e92; outline: none; box-shadow: 0 0 0 2px rgba(102,126,234,0.2); }

.login-btn {
    width: 100%; padding: 12px; border: none;
    border-radius: 8px;
    background: linear-gradient(135deg, #000428, #004e92);
    color: #fff; font-size: 14px; font-weight: 600;
    cursor: pointer; transition: 0.3s;
}
.login-btn:hover { opacity: 0.9; }

.divider {
    display: flex; align-items: center; gap: 10px;
    margin: 18px 0; color: #aaa; font-size: 13px;
}
.divider::before, .divider::after {
    content: ''; flex: 1; height: 1px; background: #e0e0e0;
}

.google-btn {
    width: 100%; padding: 11px 12px;
    border: 1px solid #ddd; border-radius: 8px;
    background: #fff; color: #444;
    font-size: 14px; font-weight: 500;
    cursor: pointer; transition: 0.2s;
    display: flex; align-items: center; justify-content: center; gap: 10px;
    text-decoration: none;
}
.google-btn:hover { background: #f8f8f8; border-color: #bbb; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
.google-icon { width: 20px; height: 20px; flex-shrink: 0; }

.errors {
    background: #ffecec; color: #d8000c;
    padding: 10px; border-radius: 6px;
    margin-bottom: 15px; font-size: 13px; text-align: left;
}

.register-link { margin-top: 18px; font-size: 13px; color: #666; }
.register-link a { color: #667eea; text-decoration: none; font-weight: 500; }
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

    <div class="divider">hoặc</div>

    <a href="<?php echo htmlspecialchars($googleAuthUrl); ?>" class="google-btn">
        <svg class="google-icon" viewBox="0 0 48 48">
            <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
            <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
            <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
            <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.18 1.48-4.97 2.31-8.16 2.31-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
        </svg>
        Đăng nhập bằng Google
    </a>

    <div class="register-link">
        Chưa có tài khoản? <a href="register.php">Đăng ký</a>
    </div>
</div>
</body>
</html>