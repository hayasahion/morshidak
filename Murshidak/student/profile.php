<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_student();
$page_title = 'الملف الشخصي';

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$user_id]);
$user = $stmt->fetch();

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="dashboard-wrapper">
    <?php include 'student_sidebar.php'; ?>

    <div class="dashboard-content">
        <h1>الملف الشخصي</h1>

        <div class="profile-header">
            <img src="<?php echo $user['image'] && file_exists(__DIR__ . '/../uploads/images/' . $user['image']) ? '../uploads/images/' . clean($user['image']) : '../assets/images/default.png'; ?>" alt="صورة المستخدم">
            <div>
                <h2><?php echo clean($user['full_name']); ?></h2>
                <p><?php echo clean($user['major'] ?: 'لم يتم تحديد التخصص'); ?></p>
            </div>
        </div>

        <div class="table-wrapper">
            <table>
                <tr><th>البريد الإلكتروني</th><td><?php echo clean($user['email']); ?></td></tr>
                <tr><th>رقم الهاتف</th><td><?php echo clean($user['phone'] ?: '—'); ?></td></tr>
                <tr><th>التخصص</th><td><?php echo clean($user['major'] ?: '—'); ?></td></tr>
                <tr>
                    <th>السيرة الذاتية</th>
                    <td>
                        <?php if ($user['cv_file']): ?>
                            <a href="../uploads/cv/<?php echo clean($user['cv_file']); ?>" target="_blank">عرض السيرة الذاتية</a>
                        <?php else: ?>
                            لم يتم رفع سيرة ذاتية بعد
                        <?php endif; ?>
                    </td>
                </tr>
                <tr><th>تاريخ الانضمام</th><td><?php echo clean($user['created_at']); ?></td></tr>
            </table>
        </div>

        <br>
        <a href="edit_profile.php" class="btn">تعديل البيانات</a>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
