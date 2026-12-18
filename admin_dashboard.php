<?php
require_once __DIR__ . '/init.php';
require_role('admin');

$statuses   = ['Open' => 'مفتوحة', 'In Progress' => 'قيد المعالجة', 'Closed' => 'مغلقة'];
$categories = ['registration' => 'تسجيل', 'documents' => 'وثائق', 'general' => 'استفسار عام'];

$fStatus   = $_GET['status'] ?? '';
$fCategory = $_GET['category'] ?? '';

if (!isset($statuses[$fStatus]))     { $fStatus = ''; }
if (!isset($categories[$fCategory])) { $fCategory = ''; }

$ticketModel = new Ticket($pdo);
$tickets = $ticketModel->getAll($fStatus, $fCategory);

$statusClass = ['Open' => 'st-open', 'In Progress' => 'st-progress', 'Closed' => 'st-closed'];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>لوحة القبول</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
  <nav class="topbar">
    <div class="topbar-inner">
      <div class="brand-box">
        <img class="brand-logo" src="images/logo.png" alt="جامعة الأقصى" />
        <span class="brand">نظام استفسارات القبول — القبول</span>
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
      <h1 class="page-title">كل التذاكر</h1>
    </div>

    <form action="admin_dashboard.php" method="GET" class="filter-bar">
      <select name="status">
        <option value="">كل الحالات</option>
        <?php foreach ($statuses as $k => $label): ?>
          <option value="<?= e($k) ?>" <?= $fStatus === $k ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
      </select>
      <select name="category">
        <option value="">كل التصنيفات</option>
        <?php foreach ($categories as $k => $label): ?>
          <option value="<?= e($k) ?>" <?= $fCategory === $k ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="btn-submit btn-inline">تصفية</button>
      <?php if ($fStatus !== '' || $fCategory !== ''): ?>
        <a href="admin_dashboard.php" class="link-btn">إلغاء</a>
      <?php endif; ?>
    </form>

    <?php if (empty($tickets)): ?>
      <div class="empty">لا توجد تذاكر مطابقة.</div>
    <?php else: ?>
      <table class="data-table">
        <thead>
          <tr>
            <th>#</th>
            <th>الموضوع</th>
            <th>الطالب</th>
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
              <td><?= e($t['first_name'] . ' ' . $t['last_name']) ?></td>
              <td><?= e($categories[$t['category']] ?? $t['category']) ?></td>
              <td><span class="badge <?= $statusClass[$t['status']] ?>"><?= e($statuses[$t['status']] ?? $t['status']) ?></span></td>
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
