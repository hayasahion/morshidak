<?php
require_once __DIR__ . '/includes/auth_check.php';
require_login();

if ($_SESSION['role'] === 'admin') {
    header('Location: admin/index.php');
} else {
    header('Location: student/profile.php');
}
exit;
