<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_admin();
$page_title = 'إدارة الطلاب';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $id = (int)$_POST['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'student'");
    $stmt->execute([$id]);
    header('Location: students.php');
    exit;
}

$search = clean($_GET['search'] ?? '');
if ($search !== '') {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE role='student' AND (full_name LIKE ? OR email LIKE ?) ORDER BY id DESC");
    $stmt->execute(["%$search%", "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM users WHERE role='student' ORDER BY id DESC");
}
$students = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="dashboard-wrapper">
    <?php include 'admin_sidebar.php'; ?>

    <div class="dashboard-content">
        <h1>إدارة الطلاب</h1>

        <form method="GET" style="margin-bottom:20px; display:flex; gap:10px; max-width:420px;">
            <input type="text" name="search" placeholder="ابحث بالاسم أو البريد..." value="<?php echo clean($search); ?>" style="flex:1; padding:10px 14px; border:1px solid var(--border); border-radius:6px;">
            <button type="submit" class="btn">بحث</button>
        </form>

        <div class="table-wrapper">
            <table>
                <tr><th>#</th><th>الاسم</th><th>البريد الإلكتروني</th><th>الهاتف</th><th>التخصص</th><th>تاريخ التسجيل</th><th>إجراءات</th></tr>
                <?php foreach ($students as $s): ?>
                    <tr>
                        <td><?php echo $s['id']; ?></td>
                        <td><?php echo clean($s['full_name']); ?></td>
                        <td><?php echo clean($s['email']); ?></td>
                        <td><?php echo clean($s['phone'] ?: '—'); ?></td>
                        <td><?php echo clean($s['major'] ?: '—'); ?></td>
                        <td><?php echo clean($s['created_at']); ?></td>
                        <td>
                            <form method="POST" onsubmit="return confirmDelete();" style="display:inline;">
                                <button type="submit" name="delete_id" value="<?php echo $s['id']; ?>" class="btn btn-danger btn-sm">حذف</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($students)): ?><tr><td colspan="7">لا يوجد طلاب مطابقون.</td></tr><?php endif; ?>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
