<?php
$pageTitle = 'Advisor Students';
include 'header.php';

?>
<div class="page-head">
  <span class="eyebrow">Advisor workspace</span>
  <h1>Assigned students</h1>
  <p>Choose a student to review their academic details and advising notes form.</p>
</div>

<section class="card"><input name="search" aria-label="Search students" placeholder="Search name or ID">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Student ID</th>
          <th>Name</th>
          <th>Major</th>
          <th>Year</th>
          <th>GPA</th>
          <th>Risk</th><th>Details</th>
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
            <td><?= e($s['risk']) ?></td><td><a href="advisor-student.php?id=<?= e($s['id']) ?>">Open →</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>

<script>
document.querySelector('[name=search]').addEventListener('input',function(){
 for(const row of document.querySelectorAll('tbody tr'))row.hidden=!row.innerText.toLowerCase().includes(this.value.toLowerCase().trim());
});
</script>
<?php include 'footer.php'; ?>
