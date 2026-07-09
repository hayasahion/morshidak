<?php
require_once __DIR__ . '/includes/auth_check.php';
$page_title = 'تسجيل الدخول';

if (isset($_SESSION['user_id'])) {
    header('Location: ' . ($_SESSION['role'] === 'admin' ? 'admin/index.php' : 'student/index.php'));
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = clean($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $errors[] = 'الرجاء إدخال البريد الإلكتروني وكلمة المرور.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];

            header('Location: ' . ($user['role'] === 'admin' ? 'admin/index.php' : 'student/index.php'));
            exit;
        } else {
            $errors[] = 'البريد الإلكتروني أو كلمة المرور غير صحيحة.';
        }
    }
}

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<div class="form-wrapper">
    <h2>تسجيل الدخول</h2>

    <?php foreach ($errors as $error): ?>
        <div class="alert alert-error"><?php echo clean($error); ?></div>
    <?php endforeach; ?>

    <form method="POST" onsubmit="return validateLoginForm();">
        <div class="form-group">
            <label for="email">البريد الإلكتروني</label>
            <input type="email" id="email" name="email" value="<?php echo clean($_POST['email'] ?? ''); ?>" required>
        </div>
        <div class="form-group">
            <label for="password">كلمة المرور</label>
            <div class="password-wrapper">
                <input type="password" id="password" name="password" required>
                <button type="button" class="toggle-password" onclick="togglePassword('password', this)">إظهار</button>
            </div>
        </div>
        <button type="submit" class="btn btn-full">دخول</button>
    </form>
    <p class="form-footer-link">ليس لديك حساب؟ <a href="register.php">إنشاء حساب جديد</a></p>
    <p class="form-footer-link" style="color:#9ca3af; font-size:12px;">حساب تجريبي للإدارة: admin@murshidak.com / admin123</p>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
