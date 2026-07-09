<?php
require_once __DIR__ . '/includes/auth_check.php';
$page_title = 'إنشاء حساب';

if (isset($_SESSION['user_id'])) {
    header('Location: ' . ($_SESSION['role'] === 'admin' ? 'admin/index.php' : 'student/index.php'));
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = clean($_POST['full_name'] ?? '');
    $email = clean($_POST['email'] ?? '');
    $phone = clean($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($full_name === '' || $email === '' || $password === '') {
        $errors[] = 'الرجاء تعبئة جميع الحقول المطلوبة.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'صيغة البريد الإلكتروني غير صحيحة.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'يجب أن تتكون كلمة المرور من 6 أحرف على الأقل.';
    }
    if ($password !== $confirm_password) {
        $errors[] = 'كلمة المرور وتأكيدها غير متطابقين.';
    }

    if (empty($errors)) {
        $check = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $check->execute([$email]);
        if ($check->fetch()) {
            $errors[] = 'يوجد حساب مسجل بهذا البريد الإلكتروني مسبقًا.';
        }
    }

    if (empty($errors)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (full_name, email, password, phone, role) VALUES (?, ?, ?, ?, "student")');
        $stmt->execute([$full_name, $email, $hashed, $phone]);

        $_SESSION['user_id'] = $pdo->lastInsertId();
        $_SESSION['user_name'] = $full_name;
        $_SESSION['role'] = 'student';

        header('Location: student/index.php');
        exit;
    }
}

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<div class="form-wrapper">
    <h2>إنشاء حساب جديد</h2>

    <?php foreach ($errors as $error): ?>
        <div class="alert alert-error"><?php echo clean($error); ?></div>
    <?php endforeach; ?>

    <form method="POST" onsubmit="return validateRegisterForm();">
        <div class="form-group">
            <label for="full_name">الاسم الكامل</label>
            <input type="text" id="full_name" name="full_name" value="<?php echo clean($_POST['full_name'] ?? ''); ?>" required>
        </div>
        <div class="form-group">
            <label for="email">البريد الإلكتروني</label>
            <input type="email" id="email" name="email" value="<?php echo clean($_POST['email'] ?? ''); ?>" required>
        </div>
        <div class="form-group">
            <label for="phone">رقم الهاتف</label>
            <input type="text" id="phone" name="phone" value="<?php echo clean($_POST['phone'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label for="password">كلمة المرور</label>
            <div class="password-wrapper">
                <input type="password" id="password" name="password" required>
                <button type="button" class="toggle-password" onclick="togglePassword('password', this)">إظهار</button>
            </div>
        </div>
        <div class="form-group">
            <label for="confirm_password">تأكيد كلمة المرور</label>
            <div class="password-wrapper">
                <input type="password" id="confirm_password" name="confirm_password" required>
                <button type="button" class="toggle-password" onclick="togglePassword('confirm_password', this)">إظهار</button>
            </div>
        </div>
        <button type="submit" class="btn btn-full">إنشاء الحساب</button>
    </form>
    <p class="form-footer-link">لديك حساب بالفعل؟ <a href="login.php">تسجيل الدخول</a></p>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
