// ======================================================
// مرشدك - جافاسكريبت بسيط جدًا
// يستخدم فقط في: التحقق من النماذج، إظهار/إخفاء كلمة المرور،
// رسائل التنبيه، تأكيد الحذف، وفتح/غلق قائمة الجوال.
// ======================================================

// فتح وإغلاق قائمة التنقل في الجوال
document.addEventListener('DOMContentLoaded', function () {
    var toggle = document.getElementById('menuToggle');
    var nav = document.getElementById('mainNav');
    if (toggle && nav) {
        toggle.addEventListener('click', function () {
            nav.classList.toggle('active');
        });
    }
});

// إظهار / إخفاء كلمة المرور
function togglePassword(fieldId, btn) {
    var field = document.getElementById(fieldId);
    if (!field) return;
    if (field.type === 'password') {
        field.type = 'text';
        btn.textContent = 'إخفاء';
    } else {
        field.type = 'password';
        btn.textContent = 'إظهار';
    }
}

// تأكيد قبل الحذف
function confirmDelete() {
    return confirm('هل أنت متأكد من رغبتك في الحذف؟ لا يمكن التراجع عن هذا الإجراء.');
}

// تأكيد قبل تسجيل الخروج
function confirmLogout() {
    return confirm('هل تريد تسجيل الخروج من حسابك؟');
}

// التحقق من نموذج التسجيل قبل الإرسال
function validateRegisterForm() {
    var name = document.getElementById('full_name').value.trim();
    var email = document.getElementById('email').value.trim();
    var password = document.getElementById('password').value;
    var confirmPass = document.getElementById('confirm_password').value;

    if (name === '' || email === '' || password === '') {
        alert('الرجاء تعبئة جميع الحقول المطلوبة.');
        return false;
    }
    if (password.length < 6) {
        alert('يجب أن تتكون كلمة المرور من 6 أحرف على الأقل.');
        return false;
    }
    if (password !== confirmPass) {
        alert('كلمة المرور وتأكيدها غير متطابقين.');
        return false;
    }
    return true;
}

// التحقق من نموذج تسجيل الدخول
function validateLoginForm() {
    var email = document.getElementById('email').value.trim();
    var password = document.getElementById('password').value;
    if (email === '' || password === '') {
        alert('الرجاء إدخال البريد الإلكتروني وكلمة المرور.');
        return false;
    }
    return true;
}

// التحقق من نموذج التواصل
function validateContactForm() {
    var name = document.getElementById('c_name').value.trim();
    var email = document.getElementById('c_email').value.trim();
    var message = document.getElementById('c_message').value.trim();
    if (name === '' || email === '' || message === '') {
        alert('الرجاء تعبئة جميع حقول نموذج التواصل.');
        return false;
    }
    return true;
}

// التأكد من اختيار إجابة في كل سؤال بالاختبار قبل الإرسال
function validateQuizForm(questionIds) {
    for (var i = 0; i < questionIds.length; i++) {
        var options = document.getElementsByName('answer[' + questionIds[i] + ']');
        var answered = false;
        for (var j = 0; j < options.length; j++) {
            if (options[j].checked) { answered = true; break; }
        }
        if (!answered) {
            alert('الرجاء الإجابة على جميع الأسئلة قبل إرسال الاختبار.');
            return false;
        }
    }
    return true;
}
