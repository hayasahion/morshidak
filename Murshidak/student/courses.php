<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_student();
$page_title = 'الدورات المقترحة';

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register_course_id'])) {
    $course_id = (int)$_POST['register_course_id'];
    $stmt = $pdo->prepare('INSERT IGNORE INTO course_registrations (user_id, course_id) VALUES (?, ?)');
    $stmt->execute([$user_id, $course_id]);
    header('Location: courses.php');
    exit;
}

$search = clean($_GET['search'] ?? '');

if ($search !== '') {
    $stmt = $pdo->prepare('SELECT co.*, ca.name AS category_name FROM courses co JOIN categories ca ON co.category_id = ca.id WHERE co.title LIKE ? OR co.description LIKE ? ORDER BY co.id DESC');
    $stmt->execute(["%$search%", "%$search%"]);
} else {
    $stmt = $pdo->query('SELECT co.*, ca.name AS category_name FROM courses co JOIN categories ca ON co.category_id = ca.id ORDER BY co.id DESC');
}
$courses = $stmt->fetchAll();

$stmt = $pdo->prepare('SELECT course_id FROM course_registrations WHERE user_id = ?');
$stmt->execute([$user_id]);
$registered_ids = array_column($stmt->fetchAll(), 'course_id');

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="dashboard-wrapper">
    <?php include 'student_sidebar.php'; ?>

    <div class="dashboard-content">
        <h1>الدورات التدريبية</h1>

        <form method="GET" style="margin-bottom:24px; display:flex; gap:10px; max-width:420px;">
            <input type="text" name="search" placeholder="ابحث عن دورة..." value="<?php echo clean($search); ?>" style="flex:1; padding:10px 14px; border:1px solid var(--border); border-radius:6px;">
            <button type="submit" class="btn">بحث</button>
        </form>

        <div class="grid">
            <?php foreach ($courses as $course): ?>
                <div class="card">
                    <span class="badge"><?php echo clean($course['category_name']); ?></span>
                    <h3 style="margin-top:10px;"><?php echo clean($course['title']); ?></h3>
                    <p><?php echo clean($course['description']); ?></p>
                    <p style="margin-top:8px;"><strong>مقدم الدورة:</strong> <?php echo clean($course['provider']); ?></p>
                    <?php if ($course['course_link']): ?>
                        <p><a href="<?php echo clean($course['course_link']); ?>" target="_blank">رابط الدورة</a></p>
                    <?php endif; ?>
                    <form method="POST" style="margin-top:14px;">
                        <?php if (in_array($course['id'], $registered_ids)): ?>
                            <button type="button" class="btn btn-outline btn-sm" disabled>مسجل بالفعل ✓</button>
                        <?php else: ?>
                            <button type="submit" name="register_course_id" value="<?php echo $course['id']; ?>" class="btn btn-sm">التسجيل في الدورة</button>
                        <?php endif; ?>
                    </form>
                </div>
            <?php endforeach; ?>
            <?php if (empty($courses)): ?><p>لا توجد نتائج مطابقة لبحثك.</p><?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
