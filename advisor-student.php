<?php
$pageTitle = 'Advisor Student Details';
include 'header.php';

// 🛑 SECURITY CHECK: Advisors only
if ($role !== 'advisor') {
    echo "<div class='card'><h2 style='color:red;'>Access Denied. Advisors only.</h2><a href='index.php' class='btn-logout'>Go back</a></div>";
    include 'footer.php';
    exit;
}

$selected = $students[0];
foreach ($students as $candidate) {
    if ($candidate['id'] === ($_GET['id'] ?? $_POST['student_id'] ?? '')) {
        $selected = $candidate;
        break;
    }
}

// PHP LOGIC: Initialize an array to hold advising notes
$advisingNotes = [
    ['date' => '2026-09-15', 'topic' => 'Semester planning', 'note' => 'Discussed course sequence and recommended reviewing prerequisites.']
];

// PHP LOGIC: Catch the form data and add to the array
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['note'])) {
    $newNote = [
        'date' => $_POST['note_date'],
        'topic' => $_POST['note_topic'],
        'note' => $_POST['note']
    ];
    // Add the new note to the top of the array
    array_unshift($advisingNotes, $newNote); 
}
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
  </section>

  <section class="card">
    <h2>Previous Advising Notes</h2>
    <div style="max-height: 250px; overflow-y: auto;">
      <?php foreach ($advisingNotes as $log): ?>
        <div class="message" style="margin-top:0;">
          <small><strong><?= e($log['date']) ?></strong> · <?= e($log['topic']) ?></small>
          <p><?= e($log['note']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
</div>

<section class="card">
  <h2>Add Advising Notes</h2>
  <form method="post" action="advisor-student.php?id=<?= e($selected['id']) ?>">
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