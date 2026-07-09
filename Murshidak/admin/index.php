<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_admin();
$page_title = 'لوحة الإدارة';

$students_count = $pdo->query("SELECT COUNT(*) AS c FROM users WHERE role='student'")->fetch()['c'];
$jobs_count = $pdo->query('SELECT COUNT(*) AS c FROM jobs')->fetch()['c'];
$courses_count = $pdo->query('SELECT COUNT(*) AS c FROM courses')->fetch()['c'];
$results_count = $pdo->query('SELECT COUNT(*) AS c FROM test_results')->fetch()['c'];
$messages_count = $pdo->query('SELECT COUNT(*) AS c FROM contact_messages')->fetch()['c'];

$recent_students = $pdo->query("SELECT * FROM users WHERE role='student' ORDER BY id DESC LIMIT 5")->fetchAll();

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="dashboard-wrapper">
    <?php include 'admin_sidebar.php'; ?>

    <div class="dashboard-content">
        <h1>مرحبًا، <?php echo clean($_SESSION['user_name']); ?> 👋</h1>

        <div class="stats-grid">
            <div class="stat-box"><div class="num"><?php echo (int)$students_count; ?></div><div class="label">إجمالي الطلاب</div></div>
            <div class="stat-box"><div class="num"><?php echo (int)$jobs_count; ?></div><div class="label">الوظائف</div></div>
            <div class="stat-box"><div class="num"><?php echo (int)$courses_count; ?></div><div class="label">الدورات</div></div>
            <div class="stat-box"><div class="num"><?php echo (int)$results_count; ?></div><div class="label">نتائج الاختبارات</div></div>
            <div class="stat-box"><div class="num"><?php echo (int)$messages_count; ?></div><div class="label">رسائل التواصل</div></div>
        </div>

        <h3 style="margin-bottom:14px;">آخر الطلاب المسجلين</h3>
        <div class="table-wrapper">
            <table>
                <tr><th>#</th><th>الاسم</th><th>البريد الإلكتروني</th><th>تاريخ التسجيل</th></tr>
                <?php foreach ($recent_students as $s): ?>
                    <tr>
                        <td><?php echo $s['id']; ?></td>
                        <td><?php echo clean($s['full_name']); ?></td>
                        <td><?php echo clean($s['email']); ?></td>
                        <td><?php echo clean($s['created_at']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
