<?php
require_once __DIR__ . '/config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean($_POST['name'] ?? '');
    $email = clean($_POST['email'] ?? '');
    $message = clean($_POST['message'] ?? '');

    if ($name === '' || $email === '' || $message === '') {
        $_SESSION['contact_error'] = 'الرجاء تعبئة جميع الحقول.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['contact_error'] = 'البريد الإلكتروني غير صحيح.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)');
        $stmt->execute([$name, $email, $message]);
        $_SESSION['contact_success'] = true;
    }
}

header('Location: index.php#contact');
exit;
