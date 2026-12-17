<?php
$pageTitle = 'Course Catalog';
include 'header.php';
$term=is_string($_GET['term']??null)?$_GET['term']:'';
$load='';
foreach($courses as $c)if($c['term']===$term)$load=$c['study_load'];
?>
<div class="page-head"><span class="eyebrow">Student</span><h1>Course catalog &amp; semester plan</h1></div>
<section class="card">
  <h2>Course catalog</h2>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Code</th><th>Course</th><th>Credits</th><th>Progress</th></tr></thead>
      <tbody>
        <?php foreach ($courses as $course): ?>
          <tr><td><?= e($course['code']) ?></td><td><?= e($course['title']) ?></td><td><?= e($course['credits']) ?></td><td><span class="pill <?= $course['status'] === 'Completed' ? 'success' : '' ?>"><?= e($course['status']) ?><?php if($course['status']==='Planned'): ?> · <a href="?term=<?= urlencode($course['term']) ?>"><?= e($course['term'].' · '.$course['study_load']) ?></a><?php endif; ?></span></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<section class="card">
  <h2>Plan a semester</h2>
<p>Choose a planned term to edit it. Saving replaces that term’s selections. Clear all to remove the plan.</p>
  
  <form method="post" action="courses.php"><?php csrf(); ?>
    <div class="form-grid">
      <div><label for="term">Semester</label><input id="term" name="term" required value="<?= e($term) ?>" placeholder="Semester and year"></div>
      <div><label for="study-load">Study load</label><select id="study-load" name="study_load" required><option value="">Select</option><option <?= $load==="Full time"?"selected":"" ?>>Full time</option><option <?= $load==="Part time"?"selected":"" ?>>Part time</option></select></div>
    </div>
    <fieldset>
      <legend>Choose courses</legend>
      <?php foreach ($courses as $course): ?>
        <?php if ($course['grade']==='-' || $course['grade']==='F'): ?>
          <label class="check"><input type="checkbox" name="courses[]" <?= $course['term']===$term?'checked':'' ?> value="<?= e($course['code']) ?>"><?= e($course['code'] . ' — ' . $course['title']) ?></label>
        <?php endif; ?>
      <?php endforeach; ?>
    </fieldset>
    <button type="submit">Save plan</button>
  </form>
</section>
<?php include 'footer.php'; ?>