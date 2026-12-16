<?php
$pageTitle = 'Advisor Students';
include 'header.php';

// Authorization check
if ($role !== 'advisor') {
    echo "<h2 style='color:red;'>Access Denied. You must be an Advisor to view this page.</h2>";
    include 'footer.php';
    exit;
}
?>

<div class="page-head">
  <span class="eyebrow">Advisor workspace</span>
  <h1>Assigned students</h1>
  <p>Choose a student to review their sample details and advising notes form.</p>
</div>

<section class="card">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Student ID</th>
          <th>Name</th>
          <th>Major</th>
          <th>Year</th>
          <th>GPA</th>
          <th>Details</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($students as $s): ?>
          <tr>
            <td><?= e($s['id']) ?></td>
            <td><?= e($s['name']) ?></td>
            <td><?= e($s['major']) ?></td>
            <td><?= e($s['year']) ?></td>
            <td><?= e($s['gpa']) ?></td>
            <td><a href="advisor-student.php?id=<?= e($s['id']) ?>">Open →</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>

<?php include 'footer.php'; ?>
