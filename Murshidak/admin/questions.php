<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_admin();
$page_title = 'إدارة أسئلة الاختبار';

$categories = $pdo->query('SELECT * FROM categories')->fetchAll();
$errors = [];

// حذف سؤال (سيتم حذف خياراته تلقائيًا عبر ON DELETE CASCADE)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_question_id'])) {
    $stmt = $pdo->prepare('DELETE FROM test_questions WHERE id = ?');
    $stmt->execute([(int)$_POST['delete_question_id']]);
    header('Location: questions.php');
    exit;
}

// حذف خيار
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_option_id'])) {
    $stmt = $pdo->prepare('DELETE FROM test_options WHERE id = ?');
    $stmt->execute([(int)$_POST['delete_option_id']]);
    header('Location: questions.php');
    exit;
}

// إضافة سؤال جديد
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_question'])) {
    $question_text = clean($_POST['question_text'] ?? '');
    $question_type = clean($_POST['question_type'] ?? '');
    if ($question_text === '' || $question_type === '') {
        $errors[] = 'الرجاء تعبئة نص السؤال ونوعه.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO test_questions (question_text, question_type) VALUES (?, ?)');
        $stmt->execute([$question_text, $question_type]);
        header('Location: questions.php');
        exit;
    }
}

// إضافة خيار لسؤال موجود
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_option'])) {
    $question_id = (int)($_POST['question_id'] ?? 0);
    $option_text = clean($_POST['option_text'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);
    if ($question_id === 0 || $option_text === '' || $category_id === 0) {
        $errors[] = 'الرجاء اختيار السؤال وتعبئة نص الخيار واختيار الفئة.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO test_options (question_id, option_text, category_id) VALUES (?, ?, ?)');
        $stmt->execute([$question_id, $option_text, $category_id]);
        header('Location: questions.php');
        exit;
    }
}

$questions = $pdo->query('SELECT * FROM test_questions ORDER BY id')->fetchAll();
foreach ($questions as &$q) {
    $stmt = $pdo->prepare('SELECT o.*, c.name AS category_name FROM test_options o JOIN categories c ON o.category_id = c.id WHERE o.question_id = ?');
    $stmt->execute([$q['id']]);
    $q['options'] = $stmt->fetchAll();
}
unset($q);

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="dashboard-wrapper">
    <?php include 'admin_sidebar.php'; ?>

    <div class="dashboard-content">
        <h1>إدارة أسئلة اختبار الإرشاد المهني</h1>

        <?php foreach ($errors as $error): ?><div class="alert alert-error"><?php echo clean($error); ?></div><?php endforeach; ?>

        <div class="form-wrapper wide" style="margin:0 0 24px;">
            <h2>إضافة سؤال جديد</h2>
            <form method="POST">
                <div class="form-group">
                    <label>نص السؤال</label>
                    <input type="text" name="question_text" required>
                </div>
                <div class="form-group">
                    <label>نوع السؤال</label>
                    <select name="question_type" required>
                        <option value="اهتمامات">اهتمامات</option>
                        <option value="مهارات">مهارات</option>
                        <option value="شخصية">شخصية</option>
                        <option value="تخصص">تخصص</option>
                        <option value="خبرات">خبرات</option>
                    </select>
                </div>
                <button type="submit" name="add_question" class="btn">إضافة السؤال</button>
            </form>
        </div>

        <div class="form-wrapper wide" style="margin:0 0 30px;">
            <h2>إضافة خيار لسؤال موجود</h2>
            <form method="POST">
                <div class="form-group">
                    <label>السؤال</label>
                    <select name="question_id" required>
                        <option value="">اختر السؤال</option>
                        <?php foreach ($questions as $q): ?>
                            <option value="<?php echo $q['id']; ?>"><?php echo clean($q['question_text']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>نص الخيار</label>
                    <input type="text" name="option_text" required>
                </div>
                <div class="form-group">
                    <label>الفئة المرتبطة بالخيار</label>
                    <select name="category_id" required>
                        <option value="">اختر الفئة</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>"><?php echo clean($cat['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" name="add_option" class="btn">إضافة الخيار</button>
            </form>
        </div>

        <h3 style="margin-bottom:14px;">الأسئلة الحالية</h3>
        <?php foreach ($questions as $q): ?>
            <div class="quiz-question">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <h3>#<?php echo $q['id']; ?> — <?php echo clean($q['question_text']); ?> <span class="badge"><?php echo clean($q['question_type']); ?></span></h3>
                    <form method="POST" onsubmit="return confirmDelete();">
                        <button type="submit" name="delete_question_id" value="<?php echo $q['id']; ?>" class="btn btn-danger btn-sm">حذف السؤال</button>
                    </form>
                </div>
                <?php foreach ($q['options'] as $opt): ?>
                    <div style="display:flex; justify-content:space-between; align-items:center; border-top:1px solid var(--border); padding:10px 0;">
                        <span><?php echo clean($opt['option_text']); ?> — <span class="badge"><?php echo clean($opt['category_name']); ?></span></span>
                        <form method="POST" onsubmit="return confirmDelete();">
                            <button type="submit" name="delete_option_id" value="<?php echo $opt['id']; ?>" class="btn btn-danger btn-sm">حذف</button>
                        </form>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($q['options'])): ?><p style="color:var(--gray); margin-top:8px;">لا توجد خيارات لهذا السؤال بعد.</p><?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
