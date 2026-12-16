<?php
$pageTitle = 'Course Catalog';
include 'header.php';

// 🛑 SECURITY CHECK: Students only
if ($role !== 'student') {
    echo "<div class='card'><h2 style='color:red;'>Access Denied. Students only.</h2><a href='index.php' class='btn-logout'>Go back</a></div>";
    include 'footer.php';
    exit;
}
?>
<div class="page-head"><span class="eyebrow">Student</span><h1>Course catalog &amp; semester plan</h1></div>
<section class="card">
  <h2>Course catalog</h2>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Code</th><th>Course</th><th>Credits</th><th>Progress</th></tr></thead>
      <tbody>
        <?php foreach ($courses as $course): ?>
          <tr><td><?= e($course['code']) ?></td><td><?= e($course['title']) ?></td><td><?= e($course['credits']) ?></td><td><span class="pill <?= $course['status'] === 'Completed' ? 'success' : '' ?>"><?= e($course['status']) ?></span></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<section class="card">
  <h2>Plan a semester</h2>
  <?php demo_notice('Semester plan'); ?>
  <form method="post" action="courses.php">
    <div class="form-grid">
      <div><label for="term">Semester</label><select id="term" name="term" required><option value="">Select</option><option>Spring 2027</option><option>Fall 2027</option></select></div>
      <div><label for="study-load">Study load</label><select id="study-load" name="study_load" required><option value="">Select</option><option>Full time</option><option>Part time</option></select></div>
    </div>
    <fieldset>
      <legend>Choose courses</legend>
      <?php foreach ($courses as $course): ?>
        <?php if ($course['status'] !== 'Completed'): ?>
          <label class="check"><input type="checkbox" name="courses[]" value="<?= e($course['code']) ?>"><?= e($course['code'] . ' — ' . $course['title']) ?></label>
        <?php endif; ?>
      <?php endforeach; ?>
    </fieldset>
    <button type="submit">Preview plan</button>
  </form>
</section>
<?php include 'footer.php'; ?>