<?php
// ========================================================
// ملف التحقق من صلاحية الدخول - يُستدعى في بداية كل صفحة محمية
// ========================================================
require_once __DIR__ . '/../config/database.php';

function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . get_base_url() . 'login.php');
        exit;
    }
}

function require_admin() {
    require_login();
    if ($_SESSION['role'] !== 'admin') {
        header('Location: ' . get_base_url() . 'index.php');
        exit;
    }
}

function require_student() {
    require_login();
    if ($_SESSION['role'] !== 'student') {
        header('Location: ' . get_base_url() . 'index.php');
        exit;
    }
}

// يحدد مسار جذر المشروع بشكل نسبي حسب مكان الصفحة الحالية (admin/ أو student/ أو الجذر)
function get_base_url() {
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
    if (strpos($script, '/admin/') !== false || strpos($script, '/student/') !== false) {
        return '../';
    }
    return '';
}
