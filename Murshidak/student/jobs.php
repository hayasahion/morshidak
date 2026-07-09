<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_student();
$page_title = 'الوظائف المناسبة';

$user_id = $_SESSION['user_id'];

// حفظ وظيفة
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_job_id'])) {
    $job_id = (int)$_POST['save_job_id'];
    $stmt = $pdo->prepare('INSERT IGNORE INTO saved_jobs (user_id, job_id) VALUES (?, ?)');
    $stmt->execute([$user_id, $job_id]);
    header('Location: jobs.php');
    exit;
}
// إلغاء حفظ وظيفة
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['unsave_job_id'])) {
    $job_id = (int)$_POST['unsave_job_id'];
    $stmt = $pdo->prepare('DELETE FROM saved_jobs WHERE user_id = ? AND job_id = ?');
    $stmt->execute([$user_id, $job_id]);
    header('Location: jobs.php');
    exit;
}

$search = clean($_GET['search'] ?? '');

if ($search !== '') {
    $stmt = $pdo->prepare('SELECT j.*, c.name AS category_name FROM jobs j JOIN categories c ON j.category_id = c.id WHERE j.title LIKE ? OR j.description LIKE ? ORDER BY j.id DESC');
    $stmt->execute(["%$search%", "%$search%"]);
} else {
    $stmt = $pdo->query('SELECT j.*, c.name AS category_name FROM jobs j JOIN categories c ON j.category_id = c.id ORDER BY j.id DESC');
}
$jobs = $stmt->fetchAll();

// جلب معرفات الوظائف المحفوظة لهذا المستخدم
$stmt = $pdo->prepare('SELECT job_id FROM saved_jobs WHERE user_id = ?');
$stmt->execute([$user_id]);
$saved_ids = array_column($stmt->fetchAll(), 'job_id');

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="dashboard-wrapper">
    <?php include 'student_sidebar.php'; ?>

    <div class="dashboard-content">
        <h1>الوظائف</h1>

        <form method="GET" style="margin-bottom:24px; display:flex; gap:10px; max-width:420px;">
            <input type="text" name="search" placeholder="ابحث عن وظيفة..." value="<?php echo clean($search); ?>" style="flex:1; padding:10px 14px; border:1px solid var(--border); border-radius:6px;">
            <button type="submit" class="btn">بحث</button>
        </form>

        <div class="grid">
            <?php foreach ($jobs as $job): ?>
                <div class="card">
                    <span class="badge"><?php echo clean($job['category_name']); ?></span>
                    <h3 style="margin-top:10px;"><?php echo clean($job['title']); ?></h3>
                    <p><?php echo clean($job['description']); ?></p>
                    <p style="margin-top:8px;"><strong>المهارات المطلوبة:</strong> <?php echo clean($job['required_skills']); ?></p>
                    <form method="POST" style="margin-top:14px;">
                        <?php if (in_array($job['id'], $saved_ids)): ?>
                            <button type="submit" name="unsave_job_id" value="<?php echo $job['id']; ?>" class="btn btn-outline btn-sm">إلغاء الحفظ</button>
                        <?php else: ?>
                            <button type="submit" name="save_job_id" value="<?php echo $job['id']; ?>" class="btn btn-sm">حفظ الوظيفة</button>
                        <?php endif; ?>
                    </form>
                </div>
            <?php endforeach; ?>
            <?php if (empty($jobs)): ?><p>لا توجد نتائج مطابقة لبحثك.</p><?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
