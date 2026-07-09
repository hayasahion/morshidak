-- ========================================================
-- قاعدة بيانات مشروع "مرشدك" - نظام الإرشاد المهني
-- ========================================================

CREATE DATABASE IF NOT EXISTS murshidak CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE murshidak;

-- ========================================================
-- جدول المستخدمين (طلاب + إداريين)
-- ========================================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    major VARCHAR(150) DEFAULT NULL,
    image VARCHAR(255) DEFAULT 'default.png',
    cv_file VARCHAR(255) DEFAULT NULL,
    role ENUM('student','admin') NOT NULL DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ========================================================
-- جدول فئات الإرشاد المهني (تقني، إداري، إبداعي، اجتماعي)
-- ========================================================
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT
) ENGINE=InnoDB;

-- ========================================================
-- جدول أسئلة اختبار الإرشاد المهني
-- ========================================================
CREATE TABLE test_questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question_text TEXT NOT NULL,
    question_type ENUM('اهتمامات','مهارات','شخصية','تخصص','خبرات') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ========================================================
-- جدول خيارات كل سؤال، كل خيار مرتبط بفئة معينة
-- ========================================================
CREATE TABLE test_options (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question_id INT NOT NULL,
    option_text VARCHAR(255) NOT NULL,
    category_id INT NOT NULL,
    FOREIGN KEY (question_id) REFERENCES test_questions(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ========================================================
-- جدول إجابات المستخدم على الاختبار (تفصيلي)
-- ========================================================
CREATE TABLE user_answers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    question_id INT NOT NULL,
    option_id INT NOT NULL,
    attempt_id INT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (question_id) REFERENCES test_questions(id) ON DELETE CASCADE,
    FOREIGN KEY (option_id) REFERENCES test_options(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ========================================================
-- جدول نتائج الاختبار (النتيجة النهائية لكل محاولة)
-- ========================================================
CREATE TABLE test_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    score INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ========================================================
-- جدول الوظائف
-- ========================================================
CREATE TABLE jobs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    required_skills TEXT,
    category_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ========================================================
-- جدول الدورات
-- ========================================================
CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    provider VARCHAR(150),
    course_link VARCHAR(255),
    category_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ========================================================
-- جدول فرص التدريب
-- ========================================================
CREATE TABLE internships (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    company VARCHAR(150),
    description TEXT,
    category_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ========================================================
-- جدول الوظائف المحفوظة من قبل الطالب
-- ========================================================
CREATE TABLE saved_jobs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    job_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE,
    UNIQUE KEY unique_save (user_id, job_id)
) ENGINE=InnoDB;

-- ========================================================
-- جدول التسجيل في الدورات
-- ========================================================
CREATE TABLE course_registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    UNIQUE KEY unique_register (user_id, course_id)
) ENGINE=InnoDB;

-- ========================================================
-- جدول رسائل تواصل معنا
-- ========================================================
CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ========================================================
-- بيانات تجريبية: الفئات
-- ========================================================
INSERT INTO categories (name, description) VALUES
('تقني', 'المجالات التقنية والبرمجة والحاسوب'),
('إداري', 'مجالات الإدارة والأعمال والتنظيم'),
('إبداعي', 'مجالات التصميم والفن والإبداع'),
('اجتماعي', 'مجالات التعليم والخدمة الاجتماعية والتواصل');

-- ========================================================
-- بيانات تجريبية: حساب إداري (كلمة المرور: admin123)
-- ========================================================
INSERT INTO users (full_name, email, password, role) VALUES
('مدير النظام', 'admin@murshidak.com', '$2y$10$DcOyGM/DXMcCr4NqrQKYDu3tGVs6/e2awb1/xBBlOSo69mkNbZXqO', 'admin');
-- ملاحظة: كلمة المرور الحقيقية هي admin123 وتم تشفيرها بـ password_hash (bcrypt)

-- ========================================================
-- بيانات تجريبية: طالب
-- ========================================================
INSERT INTO users (full_name, email, password, phone, major, role) VALUES
('أحمد محمد', 'ahmed@student.com', '$2y$10$DcOyGM/DXMcCr4NqrQKYDu3tGVs6/e2awb1/xBBlOSo69mkNbZXqO', '0599999999', 'هندسة حاسوب', 'student');
-- كلمة المرور: admin123 (نفس التشفير لأغراض التجربة)

-- ========================================================
-- بيانات تجريبية: أسئلة الاختبار وخياراتها
-- ========================================================
INSERT INTO test_questions (question_text, question_type) VALUES
('ما هو النشاط الذي تفضل قضاء وقتك فيه؟', 'اهتمامات'),
('أي المهارات التالية تصفك أكثر؟', 'مهارات'),
('كيف تصف شخصيتك في العمل الجماعي؟', 'شخصية'),
('ما هو المجال الذي تميل لدراسته أو العمل فيه؟', 'تخصص'),
('ما نوع الخبرة التي مررت بها سابقًا؟', 'خبرات');

-- خيارات السؤال 1
INSERT INTO test_options (question_id, option_text, category_id) VALUES
(1, 'برمجة تطبيقات أو مواقع', 1),
(1, 'تنظيم مشاريع وإدارة فرق', 2),
(1, 'الرسم والتصميم', 3),
(1, 'التطوع والعمل مع الناس', 4);

-- خيارات السؤال 2
INSERT INTO test_options (question_id, option_text, category_id) VALUES
(2, 'حل المشكلات المنطقية والبرمجية', 1),
(2, 'التخطيط واتخاذ القرار', 2),
(2, 'التفكير الإبداعي والابتكار', 3),
(2, 'التواصل والإقناع', 4);

-- خيارات السؤال 3
INSERT INTO test_options (question_id, option_text, category_id) VALUES
(3, 'أفضل العمل الفردي المركز', 1),
(3, 'أفضل قيادة الفريق وتوزيع المهام', 2),
(3, 'أفضل التعبير عن أفكاري بحرية', 3),
(3, 'أفضل التعاون ومساعدة الآخرين', 4);

-- خيارات السؤال 4
INSERT INTO test_options (question_id, option_text, category_id) VALUES
(4, 'علوم الحاسوب وتقنية المعلومات', 1),
(4, 'إدارة الأعمال والتسويق', 2),
(4, 'التصميم الجرافيكي والفنون', 3),
(4, 'التربية والخدمة الاجتماعية', 4);

-- خيارات السؤال 5
INSERT INTO test_options (question_id, option_text, category_id) VALUES
(5, 'مشاريع برمجية أو تقنية', 1),
(5, 'إدارة فريق أو نشاط طلابي', 2),
(5, 'أعمال فنية أو تصميمية', 3),
(5, 'أنشطة تطوعية أو تعليمية', 4);

-- ========================================================
-- بيانات تجريبية: الوظائف
-- ========================================================
INSERT INTO jobs (title, description, required_skills, category_id) VALUES
('مطور ويب', 'تطوير وصيانة مواقع وتطبيقات الويب باستخدام لغات البرمجة الحديثة.', 'PHP, JavaScript, HTML, CSS, MySQL', 1),
('محلل نظم', 'تحليل احتياجات الأعمال وتصميم الأنظمة التقنية المناسبة.', 'تحليل بيانات, UML, قواعد بيانات', 1),
('مدير مشروع', 'قيادة وتنظيم فرق العمل لتحقيق أهداف المشروع ضمن الوقت والميزانية.', 'إدارة وقت, قيادة, تخطيط', 2),
('مسؤول تسويق', 'وضع خطط تسويقية وإدارة الحملات الترويجية للمنتجات والخدمات.', 'تسويق رقمي, تحليل سوق, تواصل', 2),
('مصمم جرافيك', 'تصميم الهوية البصرية والمحتوى الإبداعي للشركات والمشاريع.', 'Photoshop, Illustrator, إبداع', 3),
('مصمم UI/UX', 'تصميم واجهات المستخدم وتجربة الاستخدام للتطبيقات والمواقع.', 'Figma, تصميم تفاعلي', 3),
('أخصائي تعليمي', 'دعم العملية التعليمية وتقديم الإرشاد الأكاديمي للطلاب.', 'تواصل, صبر, تنظيم', 4),
('أخصائي علاقات عامة', 'إدارة التواصل بين المؤسسة والجمهور والجهات الخارجية.', 'تواصل, إقناع, تنظيم فعاليات', 4);

-- ========================================================
-- بيانات تجريبية: الدورات
-- ========================================================
INSERT INTO courses (title, description, provider, course_link, category_id) VALUES
('أساسيات تطوير الويب', 'تعلم HTML, CSS, JavaScript من الصفر.', 'Udemy', 'https://udemy.com', 1),
('قواعد البيانات وSQL', 'تعلم تصميم وإدارة قواعد البيانات باستخدام MySQL.', 'Coursera', 'https://coursera.org', 1),
('أساسيات إدارة المشاريع', 'مقدمة في مبادئ ومنهجيات إدارة المشاريع.', 'edX', 'https://edx.org', 2),
('التسويق الرقمي للمبتدئين', 'تعلم أساسيات التسويق عبر منصات التواصل الاجتماعي.', 'Google Digital Garage', 'https://learndigital.withgoogle.com', 2),
('مبادئ التصميم الجرافيكي', 'تعلم أساسيات التصميم والألوان والتكوين البصري.', 'Coursera', 'https://coursera.org', 3),
('تصميم تجربة المستخدم UX', 'تعلم كيفية تصميم تجارب مستخدم فعالة وسهلة.', 'Udemy', 'https://udemy.com', 3),
('مهارات التواصل الفعال', 'تطوير مهارات التواصل والتفاعل مع الآخرين.', 'edX', 'https://edx.org', 4),
('أساسيات الإرشاد التربوي', 'مقدمة في أساليب الإرشاد والدعم الأكاديمي للطلاب.', 'Coursera', 'https://coursera.org', 4);

-- ========================================================
-- بيانات تجريبية: فرص التدريب
-- ========================================================
INSERT INTO internships (title, company, description, category_id) VALUES
('تدريب مطور ويب مبتدئ', 'شركة التقنية الحديثة', 'برنامج تدريبي لمدة 3 أشهر في تطوير الويب.', 1),
('تدريب إدارة مشاريع', 'مؤسسة الأعمال الرائدة', 'فرصة تدريب في تخطيط ومتابعة المشاريع.', 2),
('تدريب تصميم جرافيك', 'استوديو الإبداع', 'تدريب عملي في تصميم الهوية البصرية.', 3),
('تدريب إرشاد تربوي', 'مركز التطوير التربوي', 'برنامج تدريبي في الإرشاد الأكاديمي والتربوي.', 4);
