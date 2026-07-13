<?php
session_start();
include "db.php";
require 'auth.php';      // التأكد من تسجيل الدخول
require 'adminAuth.php'; // التأكد من أنه مدير (لأن الحذف صلاحية أدمن فقط)

if(isset($_GET["id"])){
    $id = $_GET["id"];
    
    // استخدام mysqli_real_escape_string للحماية من ثغرات SQL Injection
    $id = mysqli_real_escape_string($conn, $id);
    
    $sql = "DELETE FROM grades WHERE id = '$id'";
    
    if(mysqli_query($conn, $sql)){
        header("Location: grades.php?msg=Grade Deleted Successfully");
        exit();
    } else {
        header("Location: grades.php?msg=Error Deleting Grade");
        exit();
    }
} else {
    // إذا دخل المستخدم للملف بدون id، نعيده لصفحة الدرجات
    header("Location: grades.php");
    exit();
}
?>