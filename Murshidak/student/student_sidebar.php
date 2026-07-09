<?php $current = basename($_SERVER['PHP_SELF']); ?>
<aside class="sidebar">
    <h3>لوحة الطالب</h3>
    <ul>
        <li><a href="index.php" class="<?php echo $current === 'index.php' ? 'active' : ''; ?>">الرئيسية</a></li>
        <li><a href="profile.php" class="<?php echo $current === 'profile.php' ? 'active' : ''; ?>">الملف الشخصي</a></li>
        <li><a href="edit_profile.php" class="<?php echo $current === 'edit_profile.php' ? 'active' : ''; ?>">تعديل البيانات</a></li>
        <li><a href="test.php" class="<?php echo $current === 'test.php' ? 'active' : ''; ?>">اختبار الإرشاد المهني</a></li>
        <li><a href="test_result.php" class="<?php echo $current === 'test_result.php' ? 'active' : ''; ?>">نتيجة الاختبار</a></li>
        <li><a href="jobs.php" class="<?php echo $current === 'jobs.php' ? 'active' : ''; ?>">الوظائف المناسبة</a></li>
        <li><a href="courses.php" class="<?php echo $current === 'courses.php' ? 'active' : ''; ?>">الدورات المقترحة</a></li>
        <li><a href="internships.php" class="<?php echo $current === 'internships.php' ? 'active' : ''; ?>">فرص التدريب</a></li>
    </ul>
</aside>
