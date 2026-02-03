<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>الصفحة الرئيسية</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white text-center">
                    <h4>مرحباً بك في النظام يا <?php echo htmlspecialchars($_SESSION['username']); ?> 👋</h4>
                </div>
                <div class="card-body text-center">
                    <p class="lead">لقد سجلت الدخول بنجاح. يمكنك الآن تصفح النظام أو تسجيل الخروج.</p>
                    <a href="logout.php" class="btn btn-danger">تسجيل خروج</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
