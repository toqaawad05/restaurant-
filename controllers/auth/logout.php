<?php
session_start();

// تدمير الجلسة وتسجيل الخروج
session_unset();   // إزالة كل المتغيرات الجلسة
session_destroy(); // تدمير الجلسة

// إعادة التوجيه إلى الصفحة الرئيسية أو صفحة تسجيل الدخول
header("Location: ../../index.php");
exit;
?>
