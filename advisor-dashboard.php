<?php
$pageTitle = 'Advisor Dashboard';
include 'header.php';
$searchQuery=is_string($_GET['search']??null)?trim($_GET['search']):'';
$filteredStudents=array_filter($students,fn($s)=>stripos($s['name'].' '.$s['id'],$searchQuery)!==false);
$today=array_filter($appointments,fn($a)=>$a['status']==='Confirmed' && str_starts_with($a['starts'],date('Y-m-d')));
?>
<div class="page-head">
  <span class="eyebrow">Advisor Command Center</span>
  <h1>Welcome, <?= e($userName) ?></h1>
</div>

<div class="grid three">
  <div class="card stat"><span>Total Advisees</span><strong><?= count($students) ?></strong><small>Active students</small></div>
  <div class="card stat"><span>Meetings Today</span><strong><?= count($today) ?></strong><small>Confirmed</small></div>
  <div class="card stat" style="border-left: 4px solid #ef4444;">
    <span>At-Risk Students</span><strong style="color:#ef4444;"><?= count(array_filter($students,fn($s)=>$s["risk"]==="High")) ?></strong><small>GPA below 2.5</small>
  </div>
</div>

<section class="card">
  <div class="section-row"><h2>Student Roster</h2><a href="advisor-students.php">View Full Directory →</a></div>
  
  <form method="get" action="advisor-dashboard.php" style="display:flex; gap:10px; margin-bottom: 20px;">
    <input type="text" name="search" placeholder="Search by name or ID..." value="<?= e($searchQuery) ?>">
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
<script>
document.querySelector('[name=search]').addEventListener('input',function(){
 for(const row of document.querySelectorAll('tbody tr'))row.hidden=!row.innerText.toLowerCase().includes(this.value.toLowerCase().trim());
});
</script>
<section class="card"><h2>Student inbox</h2>
<?php foreach(rows("SELECT DISTINCT u.id,u.name FROM users u WHERE u.advisor_id=? AND EXISTS(SELECT 1 FROM messages m WHERE m.sender=u.id AND recipient=?)",$uid,$uid) as $r): ?>
<p><a href="messages.php?id=<?= e($r['id']) ?>"><?= e($r['name']) ?> · Messages</a></p><?php endforeach; ?>
</section>
<section class="card">
  <h2>Change Password</h2>
  <form method="post" action="advisor-dashboard.php"><?php csrf(); ?>
    <input type="hidden" name="action" value="change_password">
    <div class="form-grid">
      <div><label for="cur-pw">Current password</label><input id="cur-pw" type="password" name="current_password" required></div>
      <div><label for="new-pw">New password (10–72 bytes)</label><input id="new-pw" type="password" name="new_password" required minlength="10" maxlength="72"></div>
    </div>
    <label for="conf-pw">Confirm new password</label>
    <input id="conf-pw" type="password" name="confirm_password" required minlength="10" maxlength="72">
    <button type="submit">Update Password</button>
  </form>
</section>
<?php foreach(rows("SELECT t.*,u.name FROM tickets t JOIN users u ON t.student=u.id WHERE t.advisor_id=? AND answer IS NULL ORDER BY t.id DESC",$uid) as $r): ?>
<p><a href="requests.php?id=<?= e($r['student']) ?>"><?= e($r['name'].' · '.$r['subject']) ?></a></p><?php endforeach; ?>
</section>
<?php foreach($announcements as $a): ?><section class="card"><h2><?= e($a['title']) ?></h2><?= e($a['message']) ?></section><?php endforeach; ?>
<?php include 'footer.php'; ?>