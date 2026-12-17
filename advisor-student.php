<?php
$pageTitle = 'Advisor Student Details';
include 'header.php';

?>
<div class="page-head">
  <span class="eyebrow">Advisor workspace</span>
  <h1>Profile: <?= e($selected['name']) ?></h1>
</div>

<div class="grid two">
  <section class="card">
    <h2>Academic Details</h2>
    <dl class="details">
      <dt>ID</dt><dd><?= e($selected['id']) ?></dd>
      <dt>Major</dt><dd><?= e($selected['major']) ?></dd>
      <dt>Year</dt><dd><?= e($selected['year']) ?></dd>
      <dt>GPA</dt><dd><?= e($selected['gpa']) ?></dd>
    </dl>
    <a href="advisor-students.php">← Back to Directory</a>
    <p><a href="messages.php?id=<?= e($target) ?>">Messages</a> · <a href="requests.php?id=<?= e($target) ?>">Requests</a></p>
    <?php foreach($courses as $course): if(!$course['term'])continue; ?>
    <p><?= e(implode(' · ',[$course['code'],$course['term'],$course['status'],$course['grade']])) ?></p><?php endforeach; ?>
  </section>

  <section class="card">
    <h2>Previous Advising Notes</h2>
    <div style="max-height: 250px; overflow-y: auto;">
      <?php foreach ($advisingNotes as $log): ?>
        <div class="message" style="margin-top:0;">
          <small><strong><?= e($log['date']) ?></strong> · <?= e($log['topic']) ?></small>
          <p><?= e($log['note']) ?></p><p>Follow-up · <?= e($log['follow_up']) ?></p>
          <?php if($log['advisor_id']===$uid): ?>
          <details><summary>Edit note</summary><form method="post"><?php csrf(); ?>
          <input type="hidden" name="note_id" value="<?= $log['id'] ?>">
          <input type="date" name="note_date" value="<?= e($log['date']) ?>">
          <select name="note_topic"><?php foreach(['Semester planning','Degree progress','Academic support'] as $topic): ?><option <?= $topic===$log['topic']?'selected':'' ?>><?= e($topic) ?></option><?php endforeach; ?></select>
          <textarea name="note"><?= e($log['note']) ?></textarea><input name="follow_up" value="<?= e($log['follow_up']) ?>">
          <button>Update</button><button name="delete">Delete</button></form></details><?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
</div>

<section class="card">
  <h2>Add Advising Notes</h2>
  <form method="post" action="advisor-student.php?id=<?= e($selected['id']) ?>"><?php csrf(); ?>
    <input type="hidden" name="student_id" value="<?= e($selected['id']) ?>">
    
    <div class="form-grid">
      <div>
        <label for="note-date">Meeting date</label>
        <input id="note-date" type="date" name="note_date" required>
      </div>
      <div>
        <label for="note-topic">Topic</label>
        <select id="note-topic" name="note_topic" required>
          <option>Semester planning</option>
          <option>Degree progress</option>
          <option>Academic support</option>
        </select>
      </div>
    </div>

    <label for="note">Notes</label>
    <textarea id="note" name="note" rows="4" required placeholder="Enter notes here..."></textarea>

    <label for="follow-up">Recommended follow-up</label>
    <input id="follow-up" name="follow_up">

    <button type="submit">Save to Log</button>
  </form>
</section>

<?php include 'footer.php'; ?>