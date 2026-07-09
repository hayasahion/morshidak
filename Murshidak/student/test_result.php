<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_student();
$page_title = 'نتيجة الاختبار';

$user_id = $_SESSION['user_id'];

// آخر نتيجة
$stmt = $pdo->prepare('SELECT tr.*, c.name AS category_name, c.description AS category_desc
                        FROM test_results tr
                        JOIN categories c ON tr.category_id = c.id
                        WHERE tr.user_id = ? ORDER BY tr.created_at DESC LIMIT 1');
$stmt->execute([$user_id]);
$last_result = $stmt->fetch();

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="dashboard-wrapper">
    <?php include 'student_sidebar.php'; ?>

    <div class="dashboard-content">
        <h1>نتيجة اختبار الإرشاد المهني</h1>

        <?php if (!$last_result): ?>
            <div class="alert alert-info">
                لم تقم بإجراء الاختبار بعد. <a href="test.php"><strong>ابدأ الاختبار الآن</strong></a>
            </div>
        <?php else:
            // جلب آخر محاولة كاملة (آخر attempt_id) لحساب توزيع النقاط على كل الفئات
            $stmt = $pdo->prepare('SELECT attempt_id FROM user_answers WHERE user_id = ? ORDER BY id DESC LIMIT 1');
            $stmt->execute([$user_id]);
            $last_attempt = $stmt->fetch();

            $category_scores = [];
            $total_answers = 0;
            if ($last_attempt) {
                $stmt = $pdo->prepare('SELECT c.name, COUNT(*) AS cnt FROM user_answers ua
                                        JOIN test_options o ON ua.option_id = o.id
                                        JOIN categories c ON o.category_id = c.id
                                        WHERE ua.user_id = ? AND ua.attempt_id = ?
                                        GROUP BY c.id, c.name');
                $stmt->execute([$user_id, $last_attempt['attempt_id']]);
                $category_scores = $stmt->fetchAll();
                foreach ($category_scores as $cs) { $total_answers += $cs['cnt']; }
            }

            // الوظائف المناسبة لهذه الفئة
            $stmt = $pdo->prepare('SELECT * FROM jobs WHERE category_id = ? LIMIT 4');
            $stmt->execute([$last_result['category_id']]);
            $matched_jobs = $stmt->fetchAll();

            // الدورات المقترحة لهذه الفئة
            $stmt = $pdo->prepare('SELECT * FROM courses WHERE category_id = ? LIMIT 4');
            $stmt->execute([$last_result['category_id']]);
            $matched_courses = $stmt->fetchAll();
        ?>

        <div class="result-box">
            <p>مجالك المهني المقترح هو</p>
            <div class="category-name"><?php echo clean($last_result['category_name']); ?></div>
            <p style="color:var(--gray);"><?php echo clean($last_result['category_desc']); ?></p>
        </div>

        <?php if (!empty($category_scores)): ?>
            <h3 style="margin-bottom:12px;">توزيع نتائجك على المجالات</h3>
            <div class="table-wrapper" style="padding:20px; margin-bottom:30px;">
                <?php foreach ($category_scores as $cs):
                    $percent = $total_answers > 0 ? round(($cs['cnt'] / $total_answers) * 100) : 0;
                ?>
                    <p style="margin-top:10px;"><?php echo clean($cs['name']); ?> (<?php echo $percent; ?>%)</p>
                    <div class="progress-bar">
                        <div class="progress-bar-fill" style="width: <?php echo $percent; ?>%;"><?php echo $percent; ?>%</div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <h3 style="margin-bottom:12px;">أبرز الوظائف المناسبة لك</h3>
        <div class="grid" style="margin-bottom:30px;">
            <?php foreach ($matched_jobs as $job): ?>
                <div class="card">
                    <h3><?php echo clean($job['title']); ?></h3>
                    <p><?php echo clean($job['description']); ?></p>
                </div>
            <?php endforeach; ?>
            <?php if (empty($matched_jobs)): ?><p>لا توجد وظائف متاحة حاليًا لهذا المجال.</p><?php endif; ?>
        </div>
        <a href="jobs.php" class="btn btn-outline">عرض جميع الوظائف</a>

        <h3 style="margin:30px 0 12px;">الدورات المقترحة لتطوير مهاراتك</h3>
        <div class="grid">
            <?php foreach ($matched_courses as $course): ?>
                <div class="card">
                    <h3><?php echo clean($course['title']); ?></h3>
                    <p><?php echo clean($course['description']); ?></p>
                </div>
            <?php endforeach; ?>
            <?php if (empty($matched_courses)): ?><p>لا توجد دورات متاحة حاليًا لهذا المجال.</p><?php endif; ?>
        </div>
        <br>
        <a href="courses.php" class="btn btn-outline">عرض جميع الدورات</a>
        <br><br>
        <a href="test.php" class="btn">إعادة إجراء الاختبار</a>

        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
