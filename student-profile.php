<?php
$pageTitle = 'Student Profile';
include 'header.php';

// 🛑 SECURITY CHECK: Students only
if ($role !== 'student') {
    echo "<div class='card'><h2 style='color:red;'>Access Denied. Students only.</h2><a href='index.php' class='btn-logout'>Go back</a></div>";
    include 'footer.php';
    exit;
}
?>
<div class="page-head"><span class="eyebrow">Student</span><h1>Profile &amp; academic record</h1><p>Sample identity and course history.</p></div>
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
      <dt>Credits earned</dt><dd><?= e($student['credits']) ?></dd>
      <dt>Standing</dt><dd>Good standing</dd>
      <dt>Current term</dt><dd>Fall 2026</dd>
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
            <tr><td><?= e($course['code']) ?></td><td><?= e($course['title']) ?></td><td><?= e($course['credits']) ?></td><td><span class="pill success">Completed</span></td></tr>
          <?php endif; ?>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php include 'footer.php'; ?>