<?php
$pageTitle = 'Advisor Dashboard';
include 'header.php';

// 🛑 SECURITY CHECK: Advisors only
if ($role !== 'advisor') {
    echo "<div class='card'><h2 style='color:red;'>Access Denied. Advisors only.</h2><a href='index.php' class='btn-logout'>Go back</a></div>";
    include 'footer.php';
    exit;
}

// PHP LOGIC: Handle the search form
$searchQuery = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search'])) {
    $searchQuery = strtolower(trim($_POST['search']));
}

// PHP LOGIC: Filter the students array based on the search input
$filteredStudents = [];
foreach ($students as $s) {
    if ($searchQuery === "" || strpos(strtolower($s['name']), $searchQuery) !== false) {
        $filteredStudents[] = $s;
    }
}
?>

<div class="page-head">
  <span class="eyebrow">Advisor Command Center</span>
  <h1>Good afternoon, Dr. Nadia</h1>
</div>

<div class="grid three">
  <div class="card stat"><span>Total Advisees</span><strong><?= count($students) ?></strong><small>Active students</small></div>
  <div class="card stat"><span>Meetings Today</span><strong>2</strong><small>1 Online, 1 In-person</small></div>
  <div class="card stat" style="border-left: 4px solid #ef4444;">
    <span>At-Risk Students</span><strong style="color:#ef4444;">1</strong><small>GPA below 2.5</small>
  </div>
</div>

<section class="card">
  <div class="section-row"><h2>Student Roster</h2><a href="advisor-students.php">View Full Directory →</a></div>
  
  <!-- PHP SEARCH FORM -->
  <form method="post" action="advisor-dashboard.php" style="display:flex; gap:10px; margin-bottom: 20px;">
    <input type="text" name="search" placeholder="Search by student name..." value="<?= e($searchQuery) ?>">
    <button type="submit" style="margin-top:0; white-space:nowrap;">Search</button>
    <?php if($searchQuery): ?>
      <a href="advisor-dashboard.php" class="btn-logout" style="padding:11px 18px;">Clear</a>
    <?php endif; ?>
  </form>

  <div class="table-wrap">
    <table>
      <thead><tr><th>Student</th><th>Major</th><th>GPA</th><th>Risk Level</th><th>Action</th></tr></thead>
      <tbody>
        <?php if (count($filteredStudents) > 0): ?>
          <?php foreach ($filteredStudents as $s): ?>
          <tr>
            <td><strong><?= e($s['name']) ?></strong><br><small><?= e($s['id']) ?></small></td>
            <td><?= e($s['major']) ?></td>
            <td><strong><?= e($s['gpa']) ?></strong></td>
            <td><span class="pill <?= $s['risk']==='High'?'success':'' ?>" style="<?= $s['risk']==='High'?'background:#fee2e2; color:#991b1b;':'' ?>"><?= e($s['risk']) ?> Risk</span></td>
            <td><a href="advisor-student.php?id=<?= e($s['id']) ?>">Review →</a></td>
          </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="5" style="text-align:center; color:#68798d; padding: 20px;">No students found matching "<?= e($searchQuery) ?>"</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>
<?php include 'footer.php'; ?>