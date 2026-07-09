<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_student();
$page_title = 'فرص التدريب';

$stmt = $pdo->query('SELECT i.*, c.name AS category_name FROM internships i JOIN categories c ON i.category_id = c.id ORDER BY i.id DESC');
$internships = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="dashboard-wrapper">
    <?php include 'student_sidebar.php'; ?>

    <div class="dashboard-content">
        <h1>فرص التدريب</h1>

        <div class="grid">
            <?php foreach ($internships as $item): ?>
                <div class="card">
                    <span class="badge"><?php echo clean($item['category_name']); ?></span>
                    <h3 style="margin-top:10px;"><?php echo clean($item['title']); ?></h3>
                    <p><strong>الجهة:</strong> <?php echo clean($item['company']); ?></p>
                    <p><?php echo clean($item['description']); ?></p>
                </div>
            <?php endforeach; ?>
            <?php if (empty($internships)): ?><p>لا توجد فرص تدريب متاحة حاليًا.</p><?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
