<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_student();
$page_title = 'تعديل البيانات';

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$user_id]);
$user = $stmt->fetch();

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = clean($_POST['full_name'] ?? '');
    $phone = clean($_POST['phone'] ?? '');
    $major = clean($_POST['major'] ?? '');
    $new_password = $_POST['new_password'] ?? '';

    if ($full_name === '') {
        $errors[] = 'الاسم الكامل مطلوب.';
    }

    // رفع الصورة الشخصية
    $image_name = $user['image'];
    if (!empty($_FILES['image']['name'])) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $image_name = 'user_' . $user_id . '_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../uploads/images/' . $image_name);
        } else {
            $errors[] = 'صيغة الصورة غير مدعومة. الصيغ المسموحة: jpg, jpeg, png, gif.';
        }
    }

    // رفع السيرة الذاتية
    $cv_name = $user['cv_file'];
    if (!empty($_FILES['cv_file']['name'])) {
        $ext = strtolower(pathinfo($_FILES['cv_file']['name'], PATHINFO_EXTENSION));
        if ($ext === 'pdf') {
            $cv_name = 'cv_' . $user_id . '_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['cv_file']['tmp_name'], __DIR__ . '/../uploads/cv/' . $cv_name);
        } else {
            $errors[] = 'السيرة الذاتية يجب أن تكون بصيغة PDF فقط.';
        }
    }

    if (empty($errors)) {
        if ($new_password !== '') {
            if (strlen($new_password) < 6) {
                $errors[] = 'كلمة المرور الجديدة يجب أن تكون 6 أحرف على الأقل.';
            } else {
                $hashed = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare('UPDATE users SET full_name=?, phone=?, major=?, image=?, cv_file=?, password=? WHERE id=?');
                $stmt->execute([$full_name, $phone, $major, $image_name, $cv_name, $hashed, $user_id]);
            }
        } else {
            $stmt = $pdo->prepare('UPDATE users SET full_name=?, phone=?, major=?, image=?, cv_file=? WHERE id=?');
            $stmt->execute([$full_name, $phone, $major, $image_name, $cv_name, $user_id]);
        }

        if (empty($errors)) {
            $_SESSION['user_name'] = $full_name;
            $success = true;
            $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
            $stmt->execute([$user_id]);
            $user = $stmt->fetch();
        }
    }
}

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="dashboard-wrapper">
    <?php include 'student_sidebar.php'; ?>

    <div class="dashboard-content">
        <h1>تعديل البيانات</h1>

        <div class="form-wrapper wide">
            <?php if ($success): ?>
                <div class="alert alert-success">تم تحديث بياناتك بنجاح.</div>
            <?php endif; ?>
            <?php foreach ($errors as $error): ?>
                <div class="alert alert-error"><?php echo clean($error); ?></div>
            <?php endforeach; ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="form-row">
                    <div class="form-group">
                        <label for="full_name">الاسم الكامل</label>
                        <input type="text" id="full_name" name="full_name" value="<?php echo clean($user['full_name']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">رقم الهاتف</label>
                        <input type="text" id="phone" name="phone" value="<?php echo clean($user['phone']); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="major">التخصص</label>
                    <input type="text" id="major" name="major" value="<?php echo clean($user['major']); ?>">
                </div>

                <div class="form-group">
                    <label for="image">الصورة الشخصية</label>
                    <input type="file" id="image" name="image" accept="image/*">
                </div>

                <div class="form-group">
                    <label for="cv_file">السيرة الذاتية (PDF)</label>
                    <input type="file" id="cv_file" name="cv_file" accept="application/pdf">
                </div>

                <div class="form-group">
                    <label for="new_password">كلمة مرور جديدة (اتركها فارغة إن لم ترغب بتغييرها)</label>
                    <div class="password-wrapper">
                        <input type="password" id="new_password" name="new_password">
                        <button type="button" class="toggle-password" onclick="togglePassword('new_password', this)">إظهار</button>
                    </div>
                </div>

                <button type="submit" class="btn">حفظ التغييرات</button>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
