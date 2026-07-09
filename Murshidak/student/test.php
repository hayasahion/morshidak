<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_student();
$page_title = 'اختبار الإرشاد المهني';

$user_id = $_SESSION['user_id'];
$errors = [];

// جلب جميع الأسئلة مع خياراتها
$questions = $pdo->query('SELECT * FROM test_questions ORDER BY id')->fetchAll();
foreach ($questions as &$q) {
    $stmt = $pdo->prepare('SELECT * FROM test_options WHERE question_id = ?');
    $stmt->execute([$q['id']]);
    $q['options'] = $stmt->fetchAll();
}
unset($q);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $answers = $_POST['answer'] ?? [];

    if (count($answers) < count($questions)) {
        $errors[] = 'الرجاء الإجابة على جميع الأسئلة قبل الإرسال.';
    } else {
        $attempt_id = time();
        $scores = []; // category_id => score

        foreach ($answers as $question_id => $option_id) {
            $question_id = (int)$question_id;
            $option_id = (int)$option_id;

            // التحقق من أن الخيار فعلًا ينتمي للسؤال (حماية إضافية)
            $stmt = $pdo->prepare('SELECT * FROM test_options WHERE id = ? AND question_id = ?');
            $stmt->execute([$option_id, $question_id]);
            $option = $stmt->fetch();
            if (!$option) continue;

            $stmt = $pdo->prepare('INSERT INTO user_answers (user_id, question_id, option_id, attempt_id) VALUES (?, ?, ?, ?)');
            $stmt->execute([$user_id, $question_id, $option_id, $attempt_id]);

            $cat = $option['category_id'];
            $scores[$cat] = ($scores[$cat] ?? 0) + 1;
        }

        if (!empty($scores)) {
            // تحديد الفئة صاحبة أعلى نقاط
            arsort($scores);
            $top_category_id = array_key_first($scores);
            $top_score = $scores[$top_category_id];

            $stmt = $pdo->prepare('INSERT INTO test_results (user_id, category_id, score) VALUES (?, ?, ?)');
            $stmt->execute([$user_id, $top_category_id, $top_score]);

            header('Location: test_result.php');
            exit;
        } else {
            $errors[] = 'حدث خطأ أثناء معالجة إجاباتك، الرجاء المحاولة مرة أخرى.';
        }
    }
}

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="dashboard-wrapper">
    <?php include 'student_sidebar.php'; ?>

    <div class="dashboard-content">
        <h1>اختبار الإرشاد المهني</h1>
        <p style="margin-bottom:20px; color:var(--gray);">أجب عن الأسئلة التالية بصدق للحصول على أدق النتائج الممكنة حول مجالك المهني المناسب.</p>

        <?php foreach ($errors as $error): ?>
            <div class="alert alert-error"><?php echo clean($error); ?></div>
        <?php endforeach; ?>

        <?php $question_ids = array_column($questions, 'id'); ?>
        <form method="POST" onsubmit="return validateQuizForm([<?php echo implode(',', $question_ids); ?>]);">
            <?php $index = 0; foreach ($questions as $q): $index++; ?>
                <div class="quiz-question">
                    <h3><?php echo $index; ?>. <?php echo clean($q['question_text']); ?></h3>
                    <?php foreach ($q['options'] as $opt): ?>
                        <label class="quiz-option">
                            <input type="radio" name="answer[<?php echo $q['id']; ?>]" value="<?php echo $opt['id']; ?>" required>
                            <?php echo clean($opt['option_text']); ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>

            <button type="submit" class="btn btn-full">إرسال الاختبار</button>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
