<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_admin();
$page_title = 'إدارة الوظائف';

$categories = $pdo->query('SELECT * FROM categories')->fetchAll();
$errors = [];
$edit_job = null;

// حذف
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $stmt = $pdo->prepare('DELETE FROM jobs WHERE id = ?');
    $stmt->execute([(int)$_POST['delete_id']]);
    header('Location: jobs.php');
    exit;
}

// إضافة أو تعديل
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    $title = clean($_POST['title'] ?? '');
    $description = clean($_POST['description'] ?? '');
    $required_skills = clean($_POST['required_skills'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);
    $job_id = (int)($_POST['job_id'] ?? 0);

    if ($title === '' || $category_id === 0) {
        $errors[] = 'الرجاء تعبئة عنوان الوظيفة واختيار الفئة.';
    } else {
        if ($job_id > 0) {
            $stmt = $pdo->prepare('UPDATE jobs SET title=?, description=?, required_skills=?, category_id=? WHERE id=?');
            $stmt->execute([$title, $description, $required_skills, $category_id, $job_id]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO jobs (title, description, required_skills, category_id) VALUES (?, ?, ?, ?)');
            $stmt->execute([$title, $description, $required_skills, $category_id]);
        }
        header('Location: jobs.php');
        exit;
    }
}

// تحميل بيانات وظيفة للتعديل
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM jobs WHERE id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit_job = $stmt->fetch();
}

$jobs = $pdo->query('SELECT j.*, c.name AS category_name FROM jobs j JOIN categories c ON j.category_id = c.id ORDER BY j.id DESC')->fetchAll();

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="dashboard-wrapper">
    <?php include 'admin_sidebar.php'; ?>

    <div class="dashboard-content">
        <h1>إدارة الوظائف</h1>

        <?php foreach ($errors as $error): ?><div class="alert alert-error"><?php echo clean($error); ?></div><?php endforeach; ?>

        <div class="form-wrapper wide" style="margin:0 0 30px;">
            <h2><?php echo $edit_job ? 'تعديل الوظيفة' : 'إضافة وظيفة جديدة'; ?></h2>
            <form method="POST">
                <input type="hidden" name="job_id" value="<?php echo $edit_job['id'] ?? 0; ?>">
                <div class="form-group">
                    <label>عنوان الوظيفة</label>
                    <input type="text" name="title" value="<?php echo clean($edit_job['title'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label>الوصف</label>
                    <textarea name="description" rows="3"><?php echo clean($edit_job['description'] ?? ''); ?></textarea>
                </div>
                <div class="form-group">
                    <label>المهارات المطلوبة</label>
                    <input type="text" name="required_skills" value="<?php echo clean($edit_job['required_skills'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>الفئة</label>
                    <select name="category_id" required>
                        <option value="">اختر الفئة</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo (isset($edit_job['category_id']) && $edit_job['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                <?php echo clean($cat['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" name="save" class="btn"><?php echo $edit_job ? 'حفظ التعديلات' : 'إضافة الوظيفة'; ?></button>
                <?php if ($edit_job): ?><a href="jobs.php" class="btn btn-outline">إلغاء</a><?php endif; ?>
            </form>
        </div>

        <div class="table-wrapper">
            <table>
                <tr><th>#</th><th>العنوان</th><th>الفئة</th><th>إجراءات</th></tr>
                <?php foreach ($jobs as $job): ?>
                    <tr>
                        <td><?php echo $job['id']; ?></td>
                        <td><?php echo clean($job['title']); ?></td>
                        <td><span class="badge"><?php echo clean($job['category_name']); ?></span></td>
                        <td>
                            <a href="jobs.php?edit=<?php echo $job['id']; ?>" class="btn btn-sm btn-outline">تعديل</a>
                            <form method="POST" onsubmit="return confirmDelete();" style="display:inline;">
                                <button type="submit" name="delete_id" value="<?php echo $job['id']; ?>" class="btn btn-danger btn-sm">حذف</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
