<?php
// ========================================================
// ملف الاتصال بقاعدة البيانات - نظام مرشدك
// ========================================================

define('DB_HOST', 'localhost');
define('DB_NAME', 'morshedakk');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die('فشل الاتصال بقاعدة البيانات: ' . htmlspecialchars($e->getMessage()));
}

// بدء الجلسة في كل مكان يتم فيه تضمين هذا الملف
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ========================================================
// دالة مساعدة لتنظيف المدخلات وحماية من XSS
// ========================================================
function clean($data) {
    return htmlspecialchars(trim($data ?? ''), ENT_QUOTES, 'UTF-8');
}
