<?php
require_once __DIR__ . '/config/database.php';

$_SESSION = [];
session_unset();
session_destroy();

header('Location: index.php');
exit;
