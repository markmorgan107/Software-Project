<?php
$pageTitle = 'Student Profile';
include 'header.php';

?>
<div class="page-head"><span class="eyebrow">Student</span><h1>Profile &amp; academic record</h1><p></p></div>
<div class="grid two">
  <section class="card">
    <h2>Student information</h2>
    <dl class="details">
      <dt>Name</dt><dd><?= e($student['name']) ?></dd>
      <dt>Student ID</dt><dd><?= e($student['id']) ?></dd>
      <dt>Email</dt><dd><?= e($student['email']) ?></dd>
      <dt>Major</dt><dd><?= e($student['major']) ?></dd>
      <dt>Year</dt><dd><?= e($student['year']) ?></dd>
      <dt>Advisor</dt><dd><?= e($student['advisor']) ?></dd>
    </dl>
  </section>
  <section class="card">
    <h2>Academic summary</h2>
    <dl class="details">
      <dt>GPA</dt><dd><?= e($student['gpa']) ?></dd>
      <dt>Credits earned</dt><dd><?= e($student['credits_earned']) ?></dd>
      <dt>Standing</dt><dd><?= e($student['risk']) ?> risk</dd>
      <dt>Required credits</dt><dd><?= e($student['credits_required']) ?></dd>
    </dl>
    <a class="text-link" href="degree-progress.php">View degree requirements →</a>
  </section>
</div>
<section class="card">
  <h2>Course history</h2>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Code</th><th>Course</th><th>Credits</th><th>Status</th></tr></thead>
      <tbody>
        <?php foreach ($courses as $course): ?>
          <?php if ($course['status'] === 'Completed'): ?>
            <tr><td><?= e($course['code']) ?></td><td><?= e($course['title']) ?></td><td><?= e($course['credits']) ?></td><td><span class="pill success">Completed · <?= e($course["grade"]." · ".$course["term"]) ?></span></td></tr>
          <?php endif; ?>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<section class="card">
  <h2>Change Password</h2>
  <form method="post" action="student-profile.php"><?php csrf(); ?>
    <input type="hidden" name="action" value="change_password">
    <div class="form-grid">
      <div><label for="cur-pw">Current password</label><input id="cur-pw" type="password" name="current_password" required></div>
      <div><label for="new-pw">New password (10–72 bytes)</label><input id="new-pw" type="password" name="new_password" required minlength="10" maxlength="72"></div>
    </div>
    <label for="conf-pw">Confirm new password</label>
    <input id="conf-pw" type="password" name="confirm_password" required minlength="10" maxlength="72">
    <button type="submit">Update Password</button>
  </form>
</section>
<?php include 'footer.php'; ?>