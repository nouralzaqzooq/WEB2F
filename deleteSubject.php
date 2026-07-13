<?php
session_start();
include "db.php";
require 'auth.php';      // التأكد من تسجيل الدخول
require 'adminAuth.php'; // التأكد من صلاحيات المدير فقط

if(isset($_GET["subject_name"])){
    $subject_name = $_GET["subject_name"];
    
    // تنظيف المدخلات لحماية قاعدة البيانات
    $subject_name = mysqli_real_escape_string($conn, $subject_name);
    
    // 1. جلب معرف المادة (id) باستخدام اسم المادة لحذف الدرجات المرتبطة بها
    $get_id_sql = "SELECT id FROM subjects WHERE subject_name = '$subject_name'";
    $result = mysqli_query($conn, $get_id_sql);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $subject_id = $row['id'];
        
        // 2. حذف جميع الدرجات المرتبطة بهذه المادة من جدول grades أولاً لحل مشكلة القيد
        $delete_grades_sql = "DELETE FROM grades WHERE subject_id = '$subject_id'";
        mysqli_query($conn, $delete_grades_sql);
    }
    
    // 3. استعلام الحذف الأساسي بناءً على اسم المادة
    $sql = "DELETE FROM subjects WHERE subject_name = '$subject_name'";
    
    if(mysqli_query($conn, $sql)){
        header("Location: subjects.php?msg=Subject Deleted Successfully");
        exit();
    } else {
        header("Location: subjects.php?msg=Error Deleting Subject");
        exit();
    }
} else {
    // إعادة التوجيه في حال الوصول للملف مباشرة بدون اسم المادة
    header("Location: subjects.php");
    exit();
}
?>
