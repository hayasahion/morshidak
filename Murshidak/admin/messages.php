<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_admin();
$page_title = 'رسائل التواصل';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $stmt = $pdo->prepare('DELETE FROM contact_messages WHERE id = ?');
    $stmt->execute([(int)$_POST['delete_id']]);
    header('Location: messages.php');
    exit;
}

$messages = $pdo->query('SELECT * FROM contact_messages ORDER BY created_at DESC')->fetchAll();

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="dashboard-wrapper">
    <?php include 'admin_sidebar.php'; ?>

    <div class="dashboard-content">
        <h1>رسائل تواصل معنا</h1>

        <div class="table-wrapper">
            <table>
                <tr><th>#</th><th>الاسم</th><th>البريد الإلكتروني</th><th>الرسالة</th><th>التاريخ</th><th>إجراءات</th></tr>
                <?php foreach ($messages as $m): ?>
                    <tr>
                        <td><?php echo $m['id']; ?></td>
                        <td><?php echo clean($m['name']); ?></td>
                        <td><?php echo clean($m['email']); ?></td>
                        <td><?php echo clean($m['message']); ?></td>
                        <td><?php echo clean($m['created_at']); ?></td>
                        <td>
                            <form method="POST" onsubmit="return confirmDelete();">
                                <button type="submit" name="delete_id" value="<?php echo $m['id']; ?>" class="btn btn-danger btn-sm">حذف</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($messages)): ?><tr><td colspan="6">لا توجد رسائل حتى الآن.</td></tr><?php endif; ?>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
