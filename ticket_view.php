<?php
require_once __DIR__ . '/init.php';
require_login();

$ticketModel = new Ticket($pdo, $logger);
$replyModel  = new TicketReply($pdo);
$userModel   = new User($pdo);

$id      = (int) ($_GET['id'] ?? 0);
$ticket  = $ticketModel->findById($id);

if (!$ticket) {
    header('Location: ' . ($_SESSION['role'] === 'admin' ? 'admin_dashboard.php' : 'dashboard.php'));
    exit;
}

$isAdmin   = $_SESSION['role'] === 'admin';
$isOwner   = (int) $ticket['student_id'] === (int) $_SESSION['user_id'];

if (!$isAdmin && !$isOwner) {
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'reply') {
        $body = trim($_POST['body'] ?? '');
        if ($body !== '') {
            $added = $replyModel->add($id, (int) $_SESSION['user_id'], $body);
            if ($added && $isAdmin) {
                $ticketModel->markInProgress($id);
            }
        }
    } elseif ($action === 'close' && $isAdmin) {
        $ticketModel->close($id, (int) $_SESSION['user_id']);
    }

    header('Location: ticket_view.php?id=' . $id);
    exit;
}

$ticket  = $ticketModel->findById($id);
$student = $userModel->findById((int) $ticket['student_id']);
$replies = $replyModel->getByTicket($id);

$statusText  = ['Open' => 'مفتوحة', 'In Progress' => 'قيد المعالجة', 'Closed' => 'مغلقة'];
$statusClass = ['Open' => 'st-open', 'In Progress' => 'st-progress', 'Closed' => 'st-closed'];
$catText     = ['registration' => 'تسجيل', 'documents' => 'وثائق', 'general' => 'استفسار عام'];
$isClosed    = $ticket['status'] === 'Closed';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>تذكرة #<?= e($ticket['id']) ?></title>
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
        <a href="<?= $isAdmin ? 'admin_dashboard.php' : 'dashboard.php' ?>" class="link-btn">لوحتي</a>
        <a href="logout.php" class="link-btn logout">خروج</a>
      </div>
    </div>
  </nav>

  <main class="page page-narrow">
    <div class="page-head">
      <h1 class="page-title">تفاصيل التذكرة</h1>
      <span class="badge <?= $statusClass[$ticket['status']] ?>"><?= e($statusText[$ticket['status']]) ?></span>
    </div>

    <div class="panel">
      <div class="ticket-meta">
        <div><strong><?= e($ticket['subject']) ?></strong></div>
        <div class="muted">
          التصنيف: <?= e($catText[$ticket['category']] ?? $ticket['category']) ?>
          · الطالب: <?= e(($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? '')) ?>
          · <?= e(substr($ticket['created_at'], 0, 16)) ?>
        </div>
      </div>

      <div class="thread">
        <div class="msg msg-question">
          <div class="msg-head">السؤال الأصلي — <?= e(($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? '')) ?></div>
          <div class="msg-body"><?= nl2br(e($ticket['question'])) ?></div>
          <div class="msg-time"><?= e(substr($ticket['created_at'], 0, 16)) ?></div>
        </div>

        <?php foreach ($replies as $r): ?>
          <div class="msg <?= $r['role'] === 'admin' ? 'msg-admin' : 'msg-student' ?>">
            <div class="msg-head">
              <?= e($r['first_name'] . ' ' . $r['last_name']) ?>
              <span class="role-tag"><?= $r['role'] === 'admin' ? 'القبول' : 'طالب' ?></span>
            </div>
            <div class="msg-body"><?= nl2br(e($r['body'])) ?></div>
            <div class="msg-time"><?= e(substr($r['created_at'], 0, 16)) ?></div>
          </div>
        <?php endforeach; ?>
      </div>

      <?php if ($isClosed): ?>
        <div class="closed-note">هذه التذكرة مغلقة. لا يمكن إضافة ردود جديدة.</div>
      <?php else: ?>
        <form action="ticket_view.php?id=<?= e($ticket['id']) ?>" method="POST" class="reply-form">
          <input type="hidden" name="action" value="reply" />
          <div class="form-group">
            <label for="body">إضافة رد</label>
            <textarea id="body" name="body" rows="3" placeholder="اكتب ردك هنا" required></textarea>
          </div>
          <div class="actions-row">
            <button type="submit" class="btn-submit btn-inline">إرسال الرد</button>
          </div>
        </form>

        <?php if ($isAdmin): ?>
          <form action="ticket_view.php?id=<?= e($ticket['id']) ?>" method="POST" onsubmit="return confirm('إغلاق التذكرة؟ لن يمكن إضافة ردود بعدها.');">
            <input type="hidden" name="action" value="close" />
            <button type="submit" class="btn-close">إغلاق التذكرة</button>
          </form>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </main>
</body>
</html>
