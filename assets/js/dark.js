// تفعيل الوضع المظلم إذا كانت القيمة في localStorage هي "enabled"
const checkbox = document.getElementById('checkbox');

// التحقق إذا كانت قيمة darkMode موجودة في localStorage وإذا لم تكن موجودة نقوم بإضافتها مع القيمة "disabled"
if (localStorage.getItem('darkMode') === null) {
    localStorage.setItem('darkMode', 'disabled'); // إضافة القيمة "disabled" بشكل افتراضي
}

// استرجاع حالة الوضع من localStorage
if (localStorage.getItem('darkMode') === 'enabled') {
    document.body.classList.add('dark');
    checkbox.checked = true;  // التأكد من أن الـ checkbox مفعل إذا كان الوضع ليلي
} else {
    document.body.classList.remove('dark');
    checkbox.checked = false; // إذا كان الوضع غير ليلي، تأكد من أن الـ checkbox غير مفعل
}

// إضافة حدث التبديل
checkbox.addEventListener('change', function () {
    if (checkbox.checked) {
        document.body.classList.add('dark');
        localStorage.setItem('darkMode', 'enabled');
    } else {
        document.body.classList.remove('dark');
        localStorage.setItem('darkMode', 'disabled');
    }
});