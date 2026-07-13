<?php
session_start(); 
include 'db.php';

if(isset($_POST['email']) && isset($_POST['password'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    // التحقق من الحقول الفارغة
    if(empty($email)){
        header("Location: login.php?error=Email is empty");
        exit();
    }
    if(empty($password)){
        header("Location: login.php?error=password is empty");
        exit();
    }

    // الاستعلام الآمن باستخدام الـ Prepared Statements
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result && $result->num_rows === 1){
        $row = $result->fetch_assoc();
        
        // التحقق من كلمة السر (المشفرة أو النص العادي)
        $is_password_correct = false;
        
        if (password_verify($password, $row["password"])) {
            $is_password_correct = true;
        } elseif ($password === $row["password"]) {
            $is_password_correct = true;
            // تحديث تلقائي لقاعدة البيانات لتصبح مشفرة للمرات القادمة
            $new_hash = password_hash($password, PASSWORD_DEFAULT);
            $update = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $update->bind_param("si", $new_hash, $row['id']);
            $update->execute();
        }

        if($is_password_correct){
            // إعداد الجلسة (Session)
            $_SESSION['name'] = $row["name"];
            $_SESSION['role'] = $row["role"];
            $_SESSION['id'] = $row["id"];
            $_SESSION['user'] = $row["email"];
            $_SESSION['logged'] = TRUE;
            
            // تخزين اسم المستخدم في الكوكيز
            setcookie("user_name", $row["name"], time() + (86400 * 30), "/"); 
            
            // تحويل المستخدم بناءً على الصلاحية
            // إذا كان role = 1 (أدمن) يذهب لـ index.php
            // إذا كان أي رقم آخر يذهب لـ myGrades.php
            if ($row["role"] == 1) {
                header("Location: index.php");
            } else {
                header("Location: myGrades.php");
            }
            exit();
        } else {
            // كلمة السر خاطئة
            header("Location: login.php?error=incorrect");
            exit();
        }
    } else {
        // البريد الإلكتروني غير موجود
        header("Location: login.php?error=not registered");
        exit();
    }
} else {
    // إذا تم الوصول للصفحة بدون إرسال بيانات
    header("Location: login.php");
    exit();
}
?>