<?php
session_start();
include "db.php";
require 'auth.php';      // التأكد من تسجيل الدخول
require 'adminAuth.php'; // التأكد من صلاحيات المدير

if(isset($_GET["student_name"])){
    $student_name = $_GET["student_name"];
    
    // تنظيف المدخلات لحماية قاعدة البيانات من الاختراق
    $student_name = mysqli_real_escape_string($conn, $student_name);
    
    // 1. جلب معرف الطالب (id) أولاً باستخدام اسمه لحذف الدرجات المرتبطة به
    $get_id_sql = "SELECT id FROM students WHERE student_name = '$student_name'";
    $result = mysqli_query($conn, $get_id_sql);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $student_id = $row['id'];
        
        // 2. حذف جميع الدرجات المرتبطة بهذا الطالب من جدول grades أولاً
        $delete_grades_sql = "DELETE FROM grades WHERE student_id = '$student_id'";
        mysqli_query($conn, $delete_grades_sql);
    }
    
    // 3. استعلام الحذف الأساسي للطالب بناءً على اسم الطالب
    $sql = "DELETE FROM students WHERE student_name = '$student_name'";
    
    if(mysqli_query($conn, $sql)){
        header("Location: students.php?msg=Student Deleted Successfully");
        exit();
    } else {
        header("Location: students.php?msg=Error Deleting Student");
        exit();
    }
} else {
    // إذا لم يوجد اسم طالب، نعيد المستخدم لصفحة الطلاب
    header("Location: students.php");
    exit();
}
?>
