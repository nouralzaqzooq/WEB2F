<?php
session_start();
include "db.php";
require 'auth.php';      // التأكد من تسجيل الدخول
require 'adminAuth.php'; // التأكد من صلاحيات المدير

if(isset($_GET["id"])){
    $id = mysqli_real_escape_string($conn, $_GET["id"]);

    // حماية إضافية: منع المستخدم من حذف نفسه (اختياري لكنه احترافي)
    if($id == $_SESSION['user_id']) {
        header("Location: users.php?msg=You cannot delete your own account");
        exit();
    }
    
    $sql = "DELETE FROM users WHERE id = '$id'";
    
    if(mysqli_query($conn, $sql)){
        header("Location: users.php?msg=User Deleted Successfully");
        exit();
    } else {
        header("Location: users.php?msg=Error Deleting User");
        exit();
    }
} else {
    header("Location: users.php");
    exit();
}
?>