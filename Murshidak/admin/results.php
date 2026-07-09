<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_admin();
$page_title = 'نتائج الاختبارات';

$stmt = $pdo->query('SELECT tr.*, u.full_name, u.email, c.name AS category_name
                      FROM test_results tr
                      JOIN users u ON tr.user_id = u.id
                      JOIN categories c ON tr.category_id = c.id
                      ORDER BY tr.created_at DESC');
$results = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="dashboard-wrapper">
    <?php include 'admin_sidebar.php'; ?>

    <div class="dashboard-content">
        <h1>نتائج اختبارات الطلاب</h1>

        <div class="table-wrapper">
            <table>
                <tr><th>#</th><th>الطالب</th><th>البريد الإلكتروني</th><th>المجال المقترح</th><th>النقاط</th><th>تاريخ الاختبار</th></tr>
                <?php foreach ($results as $r): ?>
                    <tr>
                        <td><?php echo $r['id']; ?></td>
                        <td><?php echo clean($r['full_name']); ?></td>
                        <td><?php echo clean($r['email']); ?></td>
                        <td><span class="badge"><?php echo clean($r['category_name']); ?></span></td>
                        <td><?php echo (int)$r['score']; ?></td>
                        <td><?php echo clean($r['created_at']); ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($results)): ?><tr><td colspan="6">لا توجد نتائج اختبارات حتى الآن.</td></tr><?php endif; ?>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
