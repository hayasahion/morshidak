<?php $current = basename($_SERVER['PHP_SELF']); ?>
<aside class="sidebar">
    <h3>لوحة الإدارة</h3>
    <ul>
        <li><a href="index.php" class="<?php echo $current === 'index.php' ? 'active' : ''; ?>">الرئيسية</a></li>
        <li><a href="students.php" class="<?php echo $current === 'students.php' ? 'active' : ''; ?>">إدارة الطلاب</a></li>
        <li><a href="jobs.php" class="<?php echo $current === 'jobs.php' ? 'active' : ''; ?>">إدارة الوظائف</a></li>
        <li><a href="courses.php" class="<?php echo $current === 'courses.php' ? 'active' : ''; ?>">إدارة الدورات</a></li>
        <li><a href="questions.php" class="<?php echo $current === 'questions.php' ? 'active' : ''; ?>">إدارة أسئلة الاختبار</a></li>
        <li><a href="results.php" class="<?php echo $current === 'results.php' ? 'active' : ''; ?>">نتائج الاختبارات</a></li>
        <li><a href="stats.php" class="<?php echo $current === 'stats.php' ? 'active' : ''; ?>">الإحصائيات</a></li>
        <li><a href="messages.php" class="<?php echo $current === 'messages.php' ? 'active' : ''; ?>">رسائل التواصل</a></li>
    </ul>
</aside>
