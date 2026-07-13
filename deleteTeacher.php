<?php
session_start();
include "db.php";
require 'auth.php';      // التأكد من تسجيل الدخول
require 'adminAuth.php'; // التأكد من صلاحيات المدير

if(isset($_GET["teacher_name"])){
    $teacher_name = $_GET["teacher_name"];
    
    // تنظيف المدخلات لحماية قاعدة البيانات من أي تلاعب
    $teacher_name = mysqli_real_escape_string($conn, $teacher_name);
    
    // استعلام الحذف بناءً على اسم المعلم
    $sql = "DELETE FROM teachers WHERE teacher_name = '$teacher_name'";
    
    if(mysqli_query($conn, $sql)){
        header("Location: teachers.php?msg=Teacher Deleted Successfully");
        exit();
    } else {
        header("Location: teachers.php?msg=Error Deleting Teacher");
        exit();
    }
} else {
    // إعادة التوجيه في حال الوصول للملف بدون اسم معلم
    header("Location: teachers.php");
    exit();
}
?>