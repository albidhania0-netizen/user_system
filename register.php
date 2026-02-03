<?php
include("config.php");

$success = $error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    // تحقق من تنسيق البريد
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "❌ البريد الإلكتروني غير صالح.";
    } elseif (strlen($password) < 6) {
        $error = "❌ كلمة المرور يجب أن تكون 6 أحرف على الأقل.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // حماية من الحقن
        $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $email, $hashed_password);

        if ($stmt->execute()) {
            $success = "✅ تم التسجيل بنجاح! يمكنك الآن تسجيل الدخول.";
        } else {
            $error = "❌ حدث خطأ أثناء التسجيل: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل مستخدم جديد</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header text-center bg-primary text-white">
                    <h4>نموذج التسجيل الآمن</h4>
                </div>
                <div class="card-body">
                    <?php if ($success): ?>
                        <div class="alert alert-success text-center"><?= $success ?></div>
                        <div class="text-center"><a href="login.php" class="btn btn-success">الذهاب إلى تسجيل الدخول</a></div>
                    <?php elseif ($error): ?>
                        <div class="alert alert-danger text-center"><?= $error ?></div>
                    <?php endif; ?>

                    <form method="POST" action="" novalidate>
                        <div class="mb-3">
                            <label class="form-label">اسم المستخدم</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">البريد الإلكتروني</label>
                            <input type="email" name="email" class="form-control" required
                                   oninput="validateEmail(this)">
                            <div class="form-text text-danger" id="emailHint" style="display:none;">
                                تأكد من كتابة البريد بشكل صحيح مثل: example@gmail.com
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">كلمة المرور</label>
                            <input type="password" name="password" class="form-control" required minlength="6">
                            <div class="form-text">يجب أن تكون 6 أحرف على الأقل</div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">تسجيل</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function validateEmail(input) {
    const hint = document.getElementById("emailHint");
    if (!input.value.includes("@")) {
        hint.style.display = "block";
    } else {
        hint.style.display = "none";
    }
}
</script>
</body>
</html>
