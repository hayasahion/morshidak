<?php
require_once __DIR__ . '/includes/auth_check.php';
$page_title = 'الرئيسية';

$contact_success = $_SESSION['contact_success'] ?? null;
unset($_SESSION['contact_success']);
$contact_error = $_SESSION['contact_error'] ?? null;
unset($_SESSION['contact_error']);

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<!-- ===================== قسم الهيرو ===================== -->
<section class="hero">
    <div class="container">
        <h1>مرشدك.. طريقك نحو القرار المهني الصحيح</h1>
        <p>نظام إرشاد مهني ذكي يساعد الطلاب والخريجين على اكتشاف المسار المهني الأنسب لهم بناءً على مهاراتهم واهتماماتهم وشخصيتهم.</p>
        <?php if (!isset($_SESSION['user_id'])): ?>
            <a href="register.php" class="btn">ابدأ الآن مجانًا</a>
        <?php else: ?>
            <a href="<?php echo $_SESSION['role'] === 'admin' ? 'admin/index.php' : 'student/index.php'; ?>" class="btn">اذهب إلى لوحتي</a>
        <?php endif; ?>
    </div>
</section>

<!-- ===================== نبذة عن المشروع ===================== -->
<section id="about">
    <div class="container">
        <h2 class="section-title">نبذة عن المشروع</h2>
        <p class="section-subtitle">
            "مرشدك" هو منصة إلكترونية تهدف إلى مساعدة الطلاب الجامعيين والخريجين في اتخاذ قرارات مهنية مبنية على بيانات
            حقيقية، من خلال اختبار إرشاد مهني بسيط يحلل الاهتمامات والمهارات والشخصية، ثم يقترح الوظائف والتخصصات والدورات
            التدريبية والدورات وفرص التدريب الأنسب لكل مستخدم.
        </p>
    </div>
</section>

<!-- ===================== أهداف المشروع ===================== -->
<section class="bg-alt">
    <div class="container">
        <h2 class="section-title">أهداف المشروع</h2>
        <div class="grid">
            <div class="card">
                <div class="icon">🎯</div>
                <h3>توجيه دقيق</h3>
                <p>مساعدة الطالب على اختيار التخصص أو الوظيفة الأنسب لقدراته وشخصيته.</p>
            </div>
            <div class="card">
                <div class="icon">📈</div>
                <h3>تطوير المهارات</h3>
                <p>تحديد نقاط القوة والضعف واقتراح دورات لتطوير المهارات المطلوبة.</p>
            </div>
            <div class="card">
                <div class="icon">🤝</div>
                <h3>ربط بسوق العمل</h3>
                <p>تعريف الطالب بالوظائف وفرص التدريب المتاحة في مجاله.</p>
            </div>
        </div>
    </div>
</section>

<!-- ===================== خدمات النظام ===================== -->
<section id="services">
    <div class="container">
        <h2 class="section-title">خدمات النظام</h2>
        <p class="section-subtitle">مجموعة من الخدمات المتكاملة لدعم رحلتك المهنية</p>
        <div class="grid">
            <div class="card">
                <div class="icon">📝</div>
                <h3>اختبار الإرشاد المهني</h3>
                <p>اختبار تفاعلي يحلل اهتماماتك ومهاراتك وشخصيتك ليقترح لك المسار الأنسب.</p>
            </div>
            <div class="card">
                <div class="icon">💼</div>
                <h3>عرض الوظائف</h3>
                <p>تصفح وابحث عن الوظائف المناسبة لمجالك واحفظ ما يعجبك منها.</p>
            </div>
            <div class="card">
                <div class="icon">🎓</div>
                <h3>الدورات التدريبية</h3>
                <p>دورات مقترحة حسب نتيجة اختبارك للمساعدة في تطوير مهاراتك.</p>
            </div>
            <div class="card">
                <div class="icon">🏢</div>
                <h3>فرص التدريب</h3>
                <p>تعرف على فرص التدريب العملي المتاحة في المجالات المختلفة.</p>
            </div>
        </div>
    </div>
</section>

<!-- ===================== مميزات النظام ===================== -->
<section class="bg-alt">
    <div class="container">
        <h2 class="section-title">مميزات النظام</h2>
        <div class="grid">
            <div class="card">
                <div class="icon">🔒</div>
                <h3>أمان عالٍ</h3>
                <p>تشفير كامل لكلمات المرور وحماية من الاختراق والمدخلات الضارة.</p>
            </div>
            <div class="card">
                <div class="icon">⚡</div>
                <h3>سهولة الاستخدام</h3>
                <p>واجهة بسيطة وواضحة تناسب جميع المستخدمين.</p>
            </div>
            <div class="card">
                <div class="icon">📱</div>
                <h3>متوافق مع الجوال</h3>
                <p>تصميم متجاوب يعمل بسلاسة على الهاتف والكمبيوتر.</p>
            </div>
        </div>
    </div>
</section>

<!-- ===================== فريق العمل ===================== -->
<section id="team">
    <div class="container">
        <h2 class="section-title">فريق العمل</h2>
        <p class="section-subtitle">مشروع تخرج من إعداد وتطوير</p>
        <div class="grid">
            <div class="card team-member">
                <div class="avatar">ط</div>
                <h3>الطالب المطور</h3>
                <p>تصميم وتطوير النظام بالكامل</p>
            </div>
            <div class="card team-member">
                <div class="avatar">م</div>
                <h3>المشرف الأكاديمي</h3>
                <p>الإشراف والمتابعة الأكاديمية</p>
            </div>
        </div>
    </div>
</section>

<!-- ===================== تواصل معنا ===================== -->
<section class="bg-alt" id="contact">
    <div class="container">
        <h2 class="section-title">تواصل معنا</h2>
        <div class="form-wrapper">
            <?php if ($contact_success): ?>
                <div class="alert alert-success">تم إرسال رسالتك بنجاح، سنتواصل معك قريبًا.</div>
            <?php endif; ?>
            <?php if ($contact_error): ?>
                <div class="alert alert-error"><?php echo clean($contact_error); ?></div>
            <?php endif; ?>
            <form action="contact_process.php" method="POST" onsubmit="return validateContactForm();">
                <div class="form-group">
                    <label for="c_name">الاسم الكامل</label>
                    <input type="text" id="c_name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="c_email">البريد الإلكتروني</label>
                    <input type="email" id="c_email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="c_message">رسالتك</label>
                    <textarea id="c_message" name="message" rows="5" required></textarea>
                </div>
                <button type="submit" class="btn btn-full">إرسال الرسالة</button>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
