<?php
session_start();
include "db.php";

// الحماية: إذا لم يكن الطالب مسجلاً للدخول، ارجعي لصفحة الدخول
if (!isset($_SESSION['name'])) {
    header("Location: login.php");
    exit();
}

$student_name = $_SESSION['name'];

// التعديل: جلب الـ ID الحقيقي للطالب من جدول students بناءً على الاسم
$student_query = "SELECT id FROM students WHERE student_name = '$student_name'";
$result_student = mysqli_query($conn, $student_query);
$student_data = mysqli_fetch_assoc($result_student);

// تحديد الـ ID الصحيح
$real_student_id = $student_data ? $student_data['id'] : 0;
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>علاماتي - نظام إدارة المدرسة</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f3f7fa; display: flex; font-family: 'Segoe UI', sans-serif; }
        .sidebar { width: 260px; background: linear-gradient(to left, #0b1e47 0%, #1d4ed8 100%); height: 100vh; position: fixed; right: 0; padding-top: 20px; }
        .sidebar-menu { list-style: none; display: flex; flex-direction: column; }
        .sidebar-menu a { color: white; text-decoration: none; padding: 14px 20px; display: flex; align-items: center; gap: 10px; }
        .main-content { margin-right: 260px; padding: 35px; width: 100%; }
        .table-container { background: white; padding: 20px; border-radius: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #1d4ed8; color: white; padding: 12px; }
        td { padding: 12px; border-bottom: 1px solid #ddd; text-align: center; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-menu">
            <a href="myGrades.php" style="background: rgba(255,255,255,0.2);"><i class="fa-solid fa-graduation-cap"></i> علاماتي</a>
            <a href="logout.php"><i class="fa-solid fa-door-open"></i> تسجيل الخروج</a>
        </div>
    </div>

    <div class="main-content">
        <h2>أهلاً بك يا <?php echo htmlspecialchars($_SESSION['name']); ?></h2>
        <div class="table-container">
            <h3>كشف درجاتي</h3>
            <table>
                <thead>
                    <tr>
                        <th>اسم المادة</th>
                        <th>الدرجة</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // استخدام الـ ID الذي تم تصحيحه (real_student_id)
                    $query = "SELECT subjects.subject_name, grades.grade 
                              FROM grades 
                              JOIN subjects ON grades.subject_id = subjects.id 
                              WHERE grades.student_id = '$real_student_id'";
                              
                    $result = mysqli_query($conn, $query);
                    
                    if ($result && mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)){
                            echo "<tr><td>{$row['subject_name']}</td><td>{$row['grade']}</td></tr>";
                        }
                    } else {
                        echo "<tr><td colspan='2'>لا توجد درجات مسجلة لهذا الطالب</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>