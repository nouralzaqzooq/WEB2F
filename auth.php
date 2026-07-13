<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. التأكد أن المستخدم مسجل دخول (إذا لم يكن، يذهب لصفحة تسجيل الدخول)
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

// 2. الحارس الجديد: التأكد أنه أدمن (role = 1)
// إذا كان الطالب (أي role غير 1)، يتم تحويله لصفحة درجاته
if(!isset($_SESSION['role']) || $_SESSION['role'] != 1) {
    header("Location: myGrades.php");
    exit();
}
?>