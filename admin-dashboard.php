<?php
$pageTitle = 'Admin Dashboard';
include 'header.php';
function fieldsFor($kind,$row){
 global $advisors;
 $fields=match($kind){
 'student'=>['name','email','major','year','credits_required','password'],
 'advisor'=>['name','email','dept','password'],
 'course'=>['title','credits']};
 foreach($fields as $f){
    $type=match($f){'email','password'=>$f,'credits','credits_required'=>'number',default=>'text'};
    $label=ucfirst(str_replace('_',' ',$f));
    $optional=$f==='password' && $row;
    if($f==='password')$label.=$optional?' (blank keeps current)':' (10–72 bytes)';
    echo '<label>'.$label.'<input name="'.$f.'" type="'.$type.'" value="'.e($row[$f]??($f==='credits_required'?120:'')).'" '.($optional?'':'required').'></label>';
 }
 if($kind==='student'){
    echo '<label>Assigned advisor<select name="advisor_id" required><option value="">Select advisor</option>';
    foreach($advisors as $a)echo '<option value="'.e($a['id']).'" '.(($row['advisor_id']??'')===$a['id']?'selected':'').'>'.e($a['name']).'</option>';
    echo '</select></label>';
 }
}

?>
<div class="page-head">
  <span class="eyebrow">Administration</span>
  <h1>System Management Console</h1>
</div>

<div class="grid three">
  <div class="card stat"><span>Total Students</span><strong><?= count($students) ?></strong><small>Enrolled</small></div>
  <div class="card stat"><span>Faculty Advisors</span><strong><?= count($advisors) ?></strong><small>Active</small></div>
  <div class="card stat"><span>Active Courses</span><strong><?= count($courses) ?></strong><small>In Catalog</small></div>
</div>

<div class="grid two">
  <!-- STUDENT MANAGEMENT -->
  <section class="card">
    <h2>Add New Student</h2>
    <form method="POST" action="admin-dashboard.php"><?php csrf(); ?>
      <input type="hidden" name="action" value="add_student">
      <label>Student ID</label>
      <input type="text" name="id" required placeholder="e.g. 20240999">
      <?php fieldsFor('student',[]); ?>
      <button type="submit">+ Enroll Student</button>
    </form>
  </section>

  <section class="card">
    <h2>Student Directory</h2>
    <div class="table-wrap">
      <table>
        <thead><tr><th>ID</th><th>Name</th><th>Major</th><th>GPA</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach ($students as $index => $s): ?>
            <tr>
              <td><?= e($s['id']) ?></td>
              <td><strong><?= e($s['name']) ?></strong></td>
              <td><?= e($s['major']) ?></td>
              <td><?= e($s['gpa']) ?></td>
              <td>
                <form method="POST" action="admin-dashboard.php" style="margin:0;"><?php csrf(); ?>
                  <input type="hidden" name="action" value="delete_student">
                  <input type="hidden" name="id" value="<?= e($s['id']) ?>">
                  <button type="submit" style="background:#ef4444; padding:5px 10px; font-size:12px; margin:0;">Remove</button>
                </form><details><summary>Edit</summary><form method="post"><?php csrf(); ?>
 <input type="hidden" name="action" value="edit_student">
 <input type="hidden" name="id" value="<?= e($s['id']) ?>">
 <?php fieldsFor('student',$s); ?><button>Update</button></form></details>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>

<div class="grid two">
  <!-- ADVISOR MANAGEMENT -->
  <section class="card">
    <h2>Register Advisor</h2>
    <form method="POST" action="admin-dashboard.php"><?php csrf(); ?>
      <input type="hidden" name="action" value="add_advisor">
      <label>Faculty ID</label>
      <input type="text" name="id" required placeholder="e.g. ADV103">
      <?php fieldsFor('advisor',[]); ?>
      <button type="submit">+ Register Advisor</button>
    </form>
  </section>

  <section class="card">
    <h2>Advisor Roster</h2>
    <div class="table-wrap">
      <table>
        <thead><tr><th>ID</th><th>Name</th><th>Dept</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach ($advisors as $index => $a): ?>
            <tr>
              <td><?= e($a['id']) ?></td>
              <td><strong><?= e($a['name']) ?></strong></td>
              <td><?= e($a['dept']) ?></td>
              <td>
                <form method="POST" action="admin-dashboard.php" style="margin:0;"><?php csrf(); ?>
                  <input type="hidden" name="action" value="delete_advisor">
                  <input type="hidden" name="id" value="<?= e($a['id']) ?>">
                  <button type="submit" style="background:#ef4444; padding:5px 10px; font-size:12px; margin:0;">Remove</button>
                </form><details><summary>Edit</summary><form method="post"><?php csrf(); ?>
 <input type="hidden" name="action" value="edit_advisor">
 <input type="hidden" name="id" value="<?= e($a['id']) ?>">
 <?php fieldsFor('advisor',$a); ?><button>Update</button></form></details>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>

<div class="grid two">
  <!-- COURSE MANAGEMENT -->
  <section class="card">
    <h2>Create Course</h2>
    <form method="POST" action="admin-dashboard.php"><?php csrf(); ?>
      <input type="hidden" name="action" value="add_course">
      <label>Course Code</label>
      <input type="text" name="code" required placeholder="e.g. CS410">
      <label>Title</label>
      <input type="text" name="title" required placeholder="e.g. AI">
      <label>Credits</label>
      <input type="number" name="credits" required value="3">
      <button type="submit">+ Add Course</button>
    </form>
  </section>

  <section class="card">
    <h2>Course Catalog</h2>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Code</th><th>Title</th><th>Credits</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach ($courses as $index => $c): ?>
            <tr>
              <td><strong><?= e($c['code']) ?></strong></td>
              <td><?= e($c['title']) ?></td>
              <td><?= e($c['credits']) ?></td>
              <td>
                <form method="POST" action="admin-dashboard.php" style="margin:0;"><?php csrf(); ?>
                  <input type="hidden" name="action" value="delete_course">
                  <input type="hidden" name="code" value="<?= e($c['code']) ?>">
                  <button type="submit" style="background:#ef4444; padding:5px 10px; font-size:12px; margin:0;">Remove</button>
                </form><details><summary>Edit</summary><form method="post"><?php csrf(); ?>
 <input type="hidden" name="action" value="edit_course">
 <input type="hidden" name="code" value="<?= e($c['code']) ?>">
 <?php fieldsFor('course',$c); ?><button>Update</button></form></details>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>


<div class="grid two">
<section class="card"><h2>Academic records</h2>
<form method="post"><?php csrf(); ?>
<label>Student<select name="student" required><?php foreach($students as $s): ?><option value="<?= e($s['id']) ?>"><?= e($s['name'].' · '.$s['id']) ?></option><?php endforeach; ?></select></label>
<label>Course<select name="code" required><?php foreach($courses as $c): ?><option><?= e($c['code']) ?></option><?php endforeach; ?></select></label>
<label>Semester<input name="term" required></label>
<label>Grade<select name="grade"><?php foreach(array_keys(GRADES) as $g): ?><option><?= e($g) ?></option><?php endforeach; ?></select></label>
<button name="action" value="grade">Save grade</button></form>
<?php foreach(rows('SELECT * FROM records ORDER BY student,term') as $r): ?>
<form method="post" class="list-item"><?php csrf(); ?><?= e(implode(' · ',[$r['student'],$r['code'],$r['term'],$r['grade']??'Planned'])) ?>
<input type="hidden" name="student" value="<?= e($r['student']) ?>"><input type="hidden" name="code" value="<?= e($r['code']) ?>">
<button name="action" value="remove_record">Remove</button></form><?php endforeach; ?>
</section>
<section class="card"><h2>Announcements</h2>
<form method="post"><?php csrf(); ?><label>Title<input name="title" required></label><label>Message<textarea name="message" required></textarea></label><button name="action" value="publish">Publish</button></form>
<?php foreach($announcements as $ann): ?>
<form method="post"><?php csrf(); ?><input type="hidden" name="id" value="<?= $ann['id'] ?>"><input name="title" value="<?= e($ann['title']) ?>"><textarea name="message"><?= e($ann['message']) ?></textarea>
<button name="action" value="revise">Update</button><button name="action" value="withdraw">Withdraw</button></form><?php endforeach; ?>
</section></div>
<?php include 'footer.php'; ?>