<?php
$pageTitle = 'Degree Progress';
include 'header.php';

if ($role !== 'student') {
    echo "<div class='card'><h2 style='color:red;'>Access Denied. Students only.</h2><a href='index.php' class='btn-logout'>Go back</a></div>";
    include 'footer.php';
    exit;
}

// ADVANCED PHP LOGIC: Calculate credits
$completedCredits = 0;
$plannedCredits = 0;
$remainingCredits = 0;

foreach ($courses as $c) {
    if ($c['status'] === 'Completed') {
        $completedCredits += $c['credits'];
    } elseif ($c['status'] === 'Planned') {
        $plannedCredits += $c['credits'];
    } else {
        $remainingCredits += $c['credits'];
    }
}

$remainingCredits=max(0,$student['credits_required']-$completedCredits);
$totalPossible = $student['credits_required'];
$percentage = round(($student['credits_earned'] / $totalPossible) * 100);
?>
<div class="page-head"><span class="eyebrow">Student</span><h1>Degree Audit</h1></div>
<section class="card">
  <div class="section-row">
      <h2>Credits toward degree</h2>
      <strong><?= $student['credits_earned'] ?> / <?= $totalPossible ?></strong>
  </div>
  <div class="progress" role="img" aria-label="<?= $percentage ?> percent">
      <span style="width:<?= min(100,$percentage) ?>%"></span>
  </div>
  <p class="muted"><?= $percentage ?>% of required credits earned.</p>
</section>

<div class="grid three">
    <div class="card stat">
        <span>Completed Credits</span>
        <strong style="color:#10b981;"><?= $completedCredits ?></strong>
        <small>Passed courses</small>
    </div>
    <div class="card stat">
        <span>Planned Credits</span>
        <strong style="color:#3b82f6;"><?= $plannedCredits ?></strong>
        <small>All terms</small>
    </div>
    <div class="card stat">
        <span>Remaining Credits</span>
        <strong style="color:#ef4444;"><?= $remainingCredits ?></strong>
        <small>To graduate</small>
    </div>
</div>

<section class="card">
    <h2>Detailed Audit</h2>
<select aria-label="Filter by status" onchange="document.querySelectorAll('tbody tr').forEach(r=>r.hidden=this.value!=='' &amp;&amp; r.cells[3].innerText.trim()!==this.value)"><option value="">All courses</option><option>Completed</option><option>Planned</option><option>Remaining</option></select>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Code</th><th>Title</th><th>Credits</th><th>Status</th><th>Grade</th></tr></thead>
            <tbody>
                <?php foreach ($courses as $c): ?>
                <tr>
                    <td><strong><?= e($c['code']) ?></strong></td>
                    <td><?= e($c['title']) ?></td>
                    <td><?= e($c['credits']) ?></td>
                    <td>
                        <span class="pill <?= $c['status'] === 'Completed' ? 'success' : ($c['status'] === 'Planned' ? '' : 'danger') ?>" 
                              style="<?= $c['status'] === 'Planned' ? 'background:#dbeafe; color:#1e40af;' : ($c['status'] === 'Remaining' ? 'background:#fee2e2; color:#991b1b;' : '') ?>">
                            <?= e($c['status']) ?>
                        </span>
                    </td>
                    <td><strong><?= e($c['grade']) ?></strong></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php include 'footer.php'; ?>