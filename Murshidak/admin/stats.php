<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_admin();
$page_title = 'الإحصائيات';

$students_count = $pdo->query("SELECT COUNT(*) AS c FROM users WHERE role='student'")->fetch()['c'];
$jobs_count = $pdo->query('SELECT COUNT(*) AS c FROM jobs')->fetch()['c'];
$courses_count = $pdo->query('SELECT COUNT(*) AS c FROM courses')->fetch()['c'];
$internships_count = $pdo->query('SELECT COUNT(*) AS c FROM internships')->fetch()['c'];
$results_count = $pdo->query('SELECT COUNT(*) AS c FROM test_results')->fetch()['c'];
$saved_jobs_count = $pdo->query('SELECT COUNT(*) AS c FROM saved_jobs')->fetch()['c'];
$course_reg_count = $pdo->query('SELECT COUNT(*) AS c FROM course_registrations')->fetch()['c'];

// توزيع نتائج الاختبار حسب الفئة
$stmt = $pdo->query('SELECT c.name, COUNT(*) AS cnt FROM test_results tr JOIN categories c ON tr.category_id = c.id GROUP BY c.id, c.name ORDER BY cnt DESC');
$category_distribution = $stmt->fetchAll();
$max_cnt = 0;
foreach ($category_distribution as $cd) { $max_cnt = max($max_cnt, $cd['cnt']); }

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="dashboard-wrapper">
    <?php include 'admin_sidebar.php'; ?>

    <div class="dashboard-content">
        <h1>الإحصائيات العامة</h1>

        <div class="stats-grid">
            <div class="stat-box"><div class="num"><?php echo (int)$students_count; ?></div><div class="label">إجمالي الطلاب</div></div>
            <div class="stat-box"><div class="num"><?php echo (int)$jobs_count; ?></div><div class="label">الوظائف المتاحة</div></div>
            <div class="stat-box"><div class="num"><?php echo (int)$courses_count; ?></div><div class="label">الدورات المتاحة</div></div>
            <div class="stat-box"><div class="num"><?php echo (int)$internships_count; ?></div><div class="label">فرص التدريب</div></div>
            <div class="stat-box"><div class="num"><?php echo (int)$results_count; ?></div><div class="label">اختبارات مكتملة</div></div>
            <div class="stat-box"><div class="num"><?php echo (int)$saved_jobs_count; ?></div><div class="label">وظائف محفوظة</div></div>
            <div class="stat-box"><div class="num"><?php echo (int)$course_reg_count; ?></div><div class="label">تسجيلات في الدورات</div></div>
        </div>

        <h3 style="margin-bottom:14px;">توزيع نتائج الطلاب حسب المجال المهني</h3>
        <div class="table-wrapper" style="padding:24px;">
            <?php foreach ($category_distribution as $cd):
                $percent = $max_cnt > 0 ? round(($cd['cnt'] / $max_cnt) * 100) : 0;
            ?>
                <p style="margin-top:10px;"><?php echo clean($cd['name']); ?> (<?php echo (int)$cd['cnt']; ?> طالب)</p>
                <div class="progress-bar">
                    <div class="progress-bar-fill" style="width: <?php echo $percent; ?>%;"><?php echo (int)$cd['cnt']; ?></div>
                </div>
            <?php endforeach; ?>
            <?php if (empty($category_distribution)): ?><p>لا توجد بيانات كافية لعرض الإحصائيات بعد.</p><?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
