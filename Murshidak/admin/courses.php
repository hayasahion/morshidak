<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_admin();
$page_title = 'إدارة الدورات';

$categories = $pdo->query('SELECT * FROM categories')->fetchAll();
$errors = [];
$edit_course = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $stmt = $pdo->prepare('DELETE FROM courses WHERE id = ?');
    $stmt->execute([(int)$_POST['delete_id']]);
    header('Location: courses.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    $title = clean($_POST['title'] ?? '');
    $description = clean($_POST['description'] ?? '');
    $provider = clean($_POST['provider'] ?? '');
    $course_link = clean($_POST['course_link'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);
    $course_id = (int)($_POST['course_id'] ?? 0);

    if ($title === '' || $category_id === 0) {
        $errors[] = 'الرجاء تعبئة عنوان الدورة واختيار الفئة.';
    } else {
        if ($course_id > 0) {
            $stmt = $pdo->prepare('UPDATE courses SET title=?, description=?, provider=?, course_link=?, category_id=? WHERE id=?');
            $stmt->execute([$title, $description, $provider, $course_link, $category_id, $course_id]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO courses (title, description, provider, course_link, category_id) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$title, $description, $provider, $course_link, $category_id]);
        }
        header('Location: courses.php');
        exit;
    }
}

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM courses WHERE id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit_course = $stmt->fetch();
}

$courses = $pdo->query('SELECT co.*, ca.name AS category_name FROM courses co JOIN categories ca ON co.category_id = ca.id ORDER BY co.id DESC')->fetchAll();

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="dashboard-wrapper">
    <?php include 'admin_sidebar.php'; ?>

    <div class="dashboard-content">
        <h1>إدارة الدورات</h1>

        <?php foreach ($errors as $error): ?><div class="alert alert-error"><?php echo clean($error); ?></div><?php endforeach; ?>

        <div class="form-wrapper wide" style="margin:0 0 30px;">
            <h2><?php echo $edit_course ? 'تعديل الدورة' : 'إضافة دورة جديدة'; ?></h2>
            <form method="POST">
                <input type="hidden" name="course_id" value="<?php echo $edit_course['id'] ?? 0; ?>">
                <div class="form-group">
                    <label>عنوان الدورة</label>
                    <input type="text" name="title" value="<?php echo clean($edit_course['title'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label>الوصف</label>
                    <textarea name="description" rows="3"><?php echo clean($edit_course['description'] ?? ''); ?></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>مقدم الدورة</label>
                        <input type="text" name="provider" value="<?php echo clean($edit_course['provider'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label>رابط الدورة</label>
                        <input type="text" name="course_link" value="<?php echo clean($edit_course['course_link'] ?? ''); ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>الفئة</label>
                    <select name="category_id" required>
                        <option value="">اختر الفئة</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo (isset($edit_course['category_id']) && $edit_course['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                <?php echo clean($cat['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" name="save" class="btn"><?php echo $edit_course ? 'حفظ التعديلات' : 'إضافة الدورة'; ?></button>
                <?php if ($edit_course): ?><a href="courses.php" class="btn btn-outline">إلغاء</a><?php endif; ?>
            </form>
        </div>

        <div class="table-wrapper">
            <table>
                <tr><th>#</th><th>العنوان</th><th>الفئة</th><th>مقدم الدورة</th><th>إجراءات</th></tr>
                <?php foreach ($courses as $course): ?>
                    <tr>
                        <td><?php echo $course['id']; ?></td>
                        <td><?php echo clean($course['title']); ?></td>
                        <td><span class="badge"><?php echo clean($course['category_name']); ?></span></td>
                        <td><?php echo clean($course['provider']); ?></td>
                        <td>
                            <a href="courses.php?edit=<?php echo $course['id']; ?>" class="btn btn-sm btn-outline">تعديل</a>
                            <form method="POST" onsubmit="return confirmDelete();" style="display:inline;">
                                <button type="submit" name="delete_id" value="<?php echo $course['id']; ?>" class="btn btn-danger btn-sm">حذف</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
