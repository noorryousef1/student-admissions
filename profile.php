<?php
require_once __DIR__ . '/init.php';
require_login();

$userModel = new User($pdo);
$current   = $userModel->findById((int) $_SESSION['user_id']);

$errors  = [];
$success = '';
$old = [
    'first_name' => $current['first_name'],
    'last_name'  => $current['last_name'],
    'email'      => $current['email'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName  = trim($_POST['last_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');

    $old = ['first_name' => $firstName, 'last_name' => $lastName, 'email' => $email];

    if ($firstName === '' || $lastName === '' || $email === '') {
        $errors[] = 'جميع الحقول مطلوبة.';
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'صيغة البريد الإلكتروني غير صحيحة.';
    }
    $taken = $userModel->findByEmail($email);
    if ($taken && (int) $taken['id'] !== (int) $current['id']) {
        $errors[] = 'هذا البريد مستخدم من حساب آخر.';
    }

    if (empty($errors)) {
        $userModel->updateProfile((int) $current['id'], $firstName, $lastName, $email);
        $_SESSION['name'] = $firstName . ' ' . $lastName;
        $success = 'تم حفظ التعديلات بنجاح.';
    }
}

$backPage = $_SESSION['role'] === 'admin' ? 'admin_dashboard.php' : 'dashboard.php';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ملفي الشخصي</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
  <nav class="topbar">
    <div class="topbar-inner">
      <div class="brand-box">
        <img class="brand-logo" src="images/logo.png" alt="جامعة الأقصى" />
        <span class="brand">نظام استفسارات القبول</span>
      </div>
      <div class="topbar-actions">
        <span class="welcome">مرحباً، <?= e($_SESSION['name']) ?></span>
        <a href="<?= $backPage ?>" class="link-btn">لوحتي</a>
        <a href="logout.php" class="link-btn logout">خروج</a>
      </div>
    </div>
  </nav>

  <main class="page page-narrow">
    <div class="page-head">
      <h1 class="page-title">ملفي الشخصي</h1>
      <a href="<?= $backPage ?>" class="link-btn">رجوع</a>
    </div>

    <div class="panel">
      <?php if ($success): ?>
        <div class="alert-error" role="alert" style="background:#F0FDF4;color:#15803D;border-color:#BBF7D0;"><?= e($success) ?></div>
      <?php endif; ?>
      <?php if (!empty($errors)): ?>
        <div class="alert-error" role="alert">
          <?php foreach ($errors as $err): ?><div><?= e($err) ?></div><?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form action="profile.php" method="POST">
        <div class="form-group">
          <label for="first_name">الاسم الأول</label>
          <input type="text" id="first_name" name="first_name" value="<?= e($old['first_name']) ?>" required />
        </div>
        <div class="form-group">
          <label for="last_name">اسم العائلة</label>
          <input type="text" id="last_name" name="last_name" value="<?= e($old['last_name']) ?>" required />
        </div>
        <div class="form-group">
          <label for="email">البريد الإلكتروني</label>
          <input type="email" id="email" name="email" class="ltr-input" value="<?= e($old['email']) ?>" required />
        </div>
        <button type="submit" class="btn-submit">حفظ التعديلات</button>
      </form>
    </div>
  </main>
</body>
</html>
