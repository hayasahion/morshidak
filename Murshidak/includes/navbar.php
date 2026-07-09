<?php $base = get_base_url(); ?>
<header class="site-header">
    <div class="container navbar">
        <div class="logo">
            <a href="<?php echo $base; ?>index.php">مرشدك</a>
        </div>
        <button class="menu-toggle" id="menuToggle">☰</button>
        <nav class="main-nav" id="mainNav">
            <ul>
                <li><a href="<?php echo $base; ?>index.php">الرئيسية</a></li>
                <li><a href="<?php echo $base; ?>index.php#about">عن المشروع</a></li>
                <li><a href="<?php echo $base; ?>index.php#services">الخدمات</a></li>
                <li><a href="<?php echo $base; ?>index.php#team">فريق العمل</a></li>
                <li><a href="<?php echo $base; ?>index.php#contact">تواصل معنا</a></li>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <li><a href="<?php echo $base; ?>admin/index.php">لوحة التحكم</a></li>
                    <?php else: ?>
                        <li><a href="<?php echo $base; ?>student/index.php">لوحتي</a></li>
                    <?php endif; ?>
                    <li><a href="<?php echo $base; ?>logout.php" onclick="return confirmLogout();">تسجيل الخروج</a></li>
                <?php else: ?>
                    <li><a href="<?php echo $base; ?>login.php">تسجيل الدخول</a></li>
                    <li><a href="<?php echo $base; ?>register.php" class="btn-nav">إنشاء حساب</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>
