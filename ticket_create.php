<?php
require_once __DIR__ . '/init.php';
require_role('student');

$categories = ['registration' => 'تسجيل', 'documents' => 'وثائق', 'general' => 'استفسار عام'];

$errors = [];
$old = ['subject' => '', 'category' => '', 'question' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject  = trim($_POST['subject'] ?? '');
    $category = $_POST['category'] ?? '';
    $question = trim($_POST['question'] ?? '');

    $old = ['subject' => $subject, 'category' => $category, 'question' => $question];

    if ($subject === '' || $question === '') {
        $errors[] = 'الموضوع والسؤال مطلوبان.';
    }
    if (!isset($categories[$category])) {
        $errors[] = 'الرجاء اختيار تصنيف صحيح.';
    }

    if (empty($errors)) {
        $ticketModel = new Ticket($pdo, $logger);
        $id = $ticketModel->open((int) $_SESSION['user_id'], $subject, $category, $question);
        header('Location: ticket_view.php?id=' . $id);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>فتح تذكرة جديدة</title>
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
        <a href="dashboard.php" class="link-btn">لوحتي</a>
        <a href="logout.php" class="link-btn logout">خروج</a>
      </div>
    </div>
  </nav>

  <main class="page page-narrow">
    <div class="page-head">
      <h1 class="page-title">فتح تذكرة جديدة</h1>
      <a href="dashboard.php" class="link-btn">رجوع</a>
    </div>

    <div class="panel">
      <?php if (!empty($errors)): ?>
        <div class="alert-error" role="alert">
          <?php foreach ($errors as $err): ?><div><?= e($err) ?></div><?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form action="ticket_create.php" method="POST">
        <div class="form-group">
          <label for="subject">الموضوع</label>
          <input type="text" id="subject" name="subject" placeholder="عنوان مختصر للمشكلة" value="<?= e($old['subject']) ?>" required />
        </div>

        <div class="form-group">
          <label for="category">التصنيف</label>
          <select id="category" name="category" required>
            <option value="">— اختر التصنيف —</option>
            <?php foreach ($categories as $key => $label): ?>
              <option value="<?= e($key) ?>" <?= $old['category'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label for="question">السؤال / وصف المشكلة</label>
          <textarea id="question" name="question" rows="6" placeholder="اشرح استفسارك بالتفصيل" required><?= e($old['question']) ?></textarea>
        </div>

        <button type="submit" class="btn-submit">إرسال التذكرة</button>
      </form>
    </div>
  </main>
</body>
</html>
