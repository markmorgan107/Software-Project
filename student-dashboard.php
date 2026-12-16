<?php
$pageTitle = 'Student Dashboard';
include 'header.php';
$appointments=$upcoming; $next=$appointments[0]??null;
?>
<div class="page-head">
  <span class="eyebrow">Student overview</span>
  <h1>Welcome back, <?= e($student['name']) ?> 👋</h1>
</div>

<div class="grid three">
  <div class="card stat"><span>Current GPA</span><strong><?= e($student['gpa']) ?></strong><small><?= e($student['major']) ?></small></div>
  <div class="card stat"><span>Credits Earned</span><strong><?= $student['credits_earned'] ?> / <?= $student['credits_required'] ?></strong><small>Required credits</small></div>
  <div class="card stat"><span>Next Meeting</span><strong><?= e($next['date']??'—') ?></strong><small><?= $next?e($next['time'].' · '.$next['status']):'No upcoming appointments' ?></small></div>
</div>

<div class="grid two">
  <section class="card">
    <div class="section-row"><h2>Upcoming Appointments</h2><a href="appointments.php">Manage →</a></div>
    <?php foreach ($appointments as $a): ?>
      <div class="list-item">
        <div><strong><?= e($a['date']) ?> · <?= e($a['time']) ?></strong><span><?= e($a['advisor']) ?> · <?= e($a['type']) ?></span></div>
        <span class="pill <?= strtolower($a['status'])==='confirmed'?'success':'' ?>"><?= e($a['status']) ?></span>
      </div>
    <?php endforeach; ?>
  </section>
  
  <section class="card">
    <h2>System Announcements</h2>
    <?php if (empty($announcements)): ?>
        <p class="muted">No new announcements.</p>
    <?php else: ?>
        <?php foreach ($announcements as $ann): ?>
            <div class="notice" style="background:#eff6ff; border-color:#3b82f6; color:#1e40af; margin-bottom:10px;">
              <strong><?= e($ann['title']) ?></strong><br><?= e($ann['message']) ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
  </section>
</div>
<?php include 'footer.php'; ?>