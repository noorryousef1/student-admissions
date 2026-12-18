<?php
require_once __DIR__ . '/init.php';

if (isset($_SESSION['user_id'])) {
    header('Location: ' . ($_SESSION['role'] === 'admin' ? 'admin_dashboard.php' : 'dashboard.php'));
    exit;
}

$error = '';
$success = isset($_GET['registered']) ? 'تم إنشاء حسابك بنجاح، يمكنك تسجيل الدخول الآن.' : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $user = new User($pdo);
    if ($email !== '' && $password !== '' && $user->login($email, $password)) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user->id;
        $_SESSION['role']    = $user->role;
        $_SESSION['name']    = $user->firstName . ' ' . $user->lastName;

        header('Location: ' . ($user->role === 'admin' ? 'admin_dashboard.php' : 'dashboard.php'));
        exit;
    }
    $error = 'البريد الإلكتروني أو كلمة المرور غير صحيحة.';
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>تسجيل الدخول</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
  <div class="all">
    <div class="card">
      <img class="logo" src="images/logo.png" alt="جامعة الأقصى" />
      <h2>Student Admissions Inquiry System</h2>
      <h1>تسجيل الدخول</h1>
      <p>أدخل بريدك الإلكتروني وكلمة المرور للوصول إلى حسابك.</p>

      <?php if ($success): ?>
        <div class="alert-error" role="alert" style="background:#F0FDF4;color:#15803D;border-color:#BBF7D0;">
          <?= e($success) ?>
        </div>
      <?php endif; ?>

      <?php if ($error): ?>
        <div class="alert-error" role="alert"><?= e($error) ?></div>
      <?php endif; ?>

      <form action="login.php" method="POST" class="auth-form">
        <div class="form-group">
          <label for="email">البريد الإلكتروني</label>
          <input type="email" id="email" name="email" class="ltr-input" placeholder="example@university.edu" required />
        </div>

        <div class="form-group">
          <label for="password">كلمة المرور</label>
          <input type="password" id="password" name="password" class="ltr-input" placeholder="•••••••••" required />
        </div>

        <button type="submit" class="btn-submit">تسجيل الدخول</button>
      </form>

      <hr />

      <p class="card-footer">
        طالب جديد وليس لديك حساب؟
        <a href="register.php">إنشاء حساب طالب</a>
      </p>
    </div>
  </div>
</body>
</html>
