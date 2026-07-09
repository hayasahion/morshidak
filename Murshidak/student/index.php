<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_student();
$page_title = 'لوحة الطالب';

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// آخر نتيجة اختبار
$stmt = $pdo->prepare('SELECT tr.*, c.name AS category_name FROM test_results tr
                        JOIN categories c ON tr.category_id = c.id
                        WHERE tr.user_id = ? ORDER BY tr.created_at DESC LIMIT 1');
$stmt->execute([$user_id]);
$last_result = $stmt->fetch();

// عدد الوظائف المحفوظة
$stmt = $pdo->prepare('SELECT COUNT(*) AS c FROM saved_jobs WHERE user_id = ?');
$stmt->execute([$user_id]);
$saved_jobs_count = $stmt->fetch()['c'];

// عدد الدورات المسجل بها
$stmt = $pdo->prepare('SELECT COUNT(*) AS c FROM course_registrations WHERE user_id = ?');
$stmt->execute([$user_id]);
$courses_count = $stmt->fetch()['c'];

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="dashboard-wrapper">
    <?php include 'student_sidebar.php'; ?>

    <div class="dashboard-content">
        <h1>مرحبًا، <?php echo clean($user['full_name']); ?> 👋</h1>

        <div class="stats-grid">
            <div class="stat-box">
                <div class="num"><?php echo $last_result ? clean($last_result['category_name']) : '—'; ?></div>
                <div class="label">مجالك المهني المقترح</div>
            </div>
            <div class="stat-box">
                <div class="num"><?php echo (int)$saved_jobs_count; ?></div>
                <div class="label">وظائف محفوظة</div>
            </div>
            <div class="stat-box">
                <div class="num"><?php echo (int)$courses_count; ?></div>
                <div class="label">دورات مسجل بها</div>
            </div>
        </div>

        <?php if (!$last_result): ?>
            <div class="alert alert-info">
                لم تقم بإجراء اختبار الإرشاد المهني بعد. <a href="test.php"><strong>ابدأ الاختبار الآن</strong></a> لمعرفة المجال الأنسب لك.
            </div>
        <?php else: ?>
            <div class="alert alert-success">
                نتيجتك الحالية: مجال <strong><?php echo clean($last_result['category_name']); ?></strong> —
                <a href="test_result.php">عرض التفاصيل الكاملة</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
