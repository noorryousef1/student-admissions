<?php
require_once __DIR__ . '/init.php';

$errors = [];
$old = ['first_name' => '', 'last_name' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName  = trim($_POST['last_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $password  = $_POST['password'] ?? '';
    $confirm   = $_POST['confirm_password'] ?? '';

    $old['first_name'] = $firstName;
    $old['last_name']  = $lastName;
    $old['email']      = $email;

    if ($firstName === '' || $lastName === '' || $email === '' || $password === '') {
        $errors[] = 'جميع الحقول مطلوبة.';
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'صيغة البريد الإلكتروني غير صحيحة.';
    }
    if ($password !== '' && strlen($password) < 6) {
        $errors[] = 'كلمة المرور يجب أن تكون 6 أحرف على الأقل.';
    }
    if ($password !== $confirm) {
        $errors[] = 'كلمتا المرور غير متطابقتين.';
    }

    if (empty($errors)) {
        $user = new User($pdo);
        if ($user->register($firstName, $lastName, $email, $password)) {
            header('Location: login.php?registered=1');
            exit;
        }
        $errors[] = 'هذا البريد الإلكتروني مسجّل بالفعل.';
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>انشاء حساب طالب</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
  <div class="all">
    <div class="card">
      <img class="logo" src="images/logo.png" alt="جامعة الأقصى" />
      <h2>Student Admissions Inquiry System</h2>
      <h1>إنشاء حساب طالب</h1>
      <p>ادخل بياناتك لإنشاء حساب جديد في نظام الإستفسارات والقبول</p>

      <?php if (!empty($errors)): ?>
        <div class="alert-error" role="alert">
          <?php foreach ($errors as $err): ?>
            <div><?= e($err) ?></div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form action="register.php" method="POST" class="auth-form">
        <div class="form-group">
          <label for="first_name">الاسم الأول</label>
          <input type="text" id="first_name" name="first_name" placeholder="مثال: أحمد" value="<?= e($old['first_name']) ?>" required />
        </div>

        <div class="form-group">
          <label for="last_name">اسم العائلة</label>
          <input type="text" id="last_name" name="last_name" placeholder="مثال: محمد" value="<?= e($old['last_name']) ?>" required />
        </div>

        <div class="form-group">
          <label for="email">البريد الإلكتروني</label>
          <input type="email" id="email" name="email" class="ltr-input" placeholder="example@university.edu" value="<?= e($old['email']) ?>" required />
        </div>

        <div class="form-group">
          <label for="password">كلمة المرور</label>
          <input type="password" id="password" name="password" class="ltr-input" placeholder="••••••••" required />
        </div>

        <div class="form-group">
          <label for="confirm-password">تأكيد كلمة المرور</label>
          <input type="password" id="confirm-password" name="confirm_password" class="ltr-input" placeholder="••••••••" required />
        </div>

        <button type="submit" class="btn-submit">إنشاء الحساب</button>
      </form>

      <hr class="card-divider" />

      <p class="card-footer">
        لديك حساب بالفعل؟
        <a href="login.php">تسجيل الدخول</a>
      </p>
    </div>
  </div>
</body>
</html>
