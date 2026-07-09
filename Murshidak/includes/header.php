<?php
// $page_title يجب تعريفه في الصفحة قبل تضمين هذا الملف
$base = get_base_url();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo isset($page_title) ? clean($page_title) . ' - مرشدك' : 'مرشدك'; ?></title>
<link rel="stylesheet" href="<?php echo $base; ?>assets/css/style.css">
</head>
<body>
