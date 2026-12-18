<?php
require_once __DIR__ . '/init.php';
require_role('student');

$ticketModel = new Ticket($pdo);
$tickets = $ticketModel->getByStudent((int) $_SESSION['user_id']);

$statusText = ['Open' => 'مفتوحة', 'In Progress' => 'قيد المعالجة', 'Closed' => 'مغلقة'];
$statusClass = ['Open' => 'st-open', 'In Progress' => 'st-progress', 'Closed' => 'st-closed'];
$catText = ['registration' => 'تسجيل', 'documents' => 'وثائق', 'general' => 'استفسار عام'];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>لوحة الطالب</title>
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
        <a href="profile.php" class="link-btn">ملفي</a>
        <a href="logout.php" class="link-btn logout">خروج</a>
      </div>
    </div>
  </nav>

  <main class="page">
    <div class="page-head">
      <h1 class="page-title">تذاكري</h1>
      <a href="ticket_create.php" class="btn-submit btn-inline">+ فتح تذكرة جديدة</a>
    </div>

    <?php if (empty($tickets)): ?>
      <div class="empty">لا توجد تذاكر بعد. ابدأ بفتح تذكرة جديدة.</div>
    <?php else: ?>
      <table class="data-table">
        <thead>
          <tr>
            <th>#</th>
            <th>الموضوع</th>
            <th>التصنيف</th>
            <th>الحالة</th>
            <th>التاريخ</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php $seq = count($tickets); ?>
          <?php foreach ($tickets as $t): ?>
            <tr>
              <td><?= $seq-- ?></td>
              <td><?= e($t['subject']) ?></td>
              <td><?= e($catText[$t['category']] ?? $t['category']) ?></td>
              <td><span class="badge <?= $statusClass[$t['status']] ?>"><?= e($statusText[$t['status']] ?? $t['status']) ?></span></td>
              <td class="muted"><?= e(substr($t['created_at'], 0, 16)) ?></td>
              <td><a href="ticket_view.php?id=<?= e($t['id']) ?>" class="link-btn">عرض</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </main>
</body>
</html>
