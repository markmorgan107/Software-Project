<?php
$pageTitle = 'Appointments';
include 'header.php';

?>
<div class="page-head"><span class="eyebrow"><?= e(ucfirst($role)) ?></span><h1>Advising appointments</h1></div>
<div class="grid two">
  <section class="card">
    <h2>Appointment list</h2>
    <?php foreach ($appointments as $a): ?>
      <div class="list-item" style="flex-wrap: wrap;">
        <div>
            <strong><?= e($a['date'] . ' · ' . $a['time']) ?></strong>
            <span><?= e(($role==='student'?$a['advisor']:$a['student_name']) . ' · ' . $a['type']) ?></span>
        </div>
        <div style="display:flex; gap:10px; align-items:center;">
            <span class="pill <?= strtolower($a['status'])==='confirmed'?'success':'' ?>"><?= e($a['status']) ?></span>
            <?php if ($a['link'] && strtolower($a['status']) === 'confirmed'): ?>
                <a href="<?= e($a['link']) ?>" class="btn-primary" style="padding: 6px 12px; font-size:12px;">Join Room</a>
            <?php endif; ?>
          <?php if(in_array($a['status'],['Pending','Confirmed'])): ?>
          <form method="post"><?php csrf(); ?><input type="hidden" name="meeting" value="<?= $a['id'] ?>">
            <?php if($role==='advisor'): ?><button name="status" value="<?= $a['status']==='Pending'?'Confirmed':'Completed' ?>"><?= $a['status']==='Pending'?'Confirm':'Complete' ?></button><?php endif; ?>
            <button name="status" value="Cancelled">Cancel</button>
          </form><?php endif; ?>
        </div>
        <?php if($saved=one('SELECT body FROM room_notes WHERE meeting=? AND owner=?',$a['id'],$uid)): ?><p>Private notes · <?= e($saved['body']) ?></p><?php endif; ?>
      </div>
    <?php endforeach; ?>
  </section>
  <?php if($role==="student"): ?><section class="card">
    <h2>Book an appointment</h2>
    
    <form method="post" action="appointments.php"><?php csrf(); ?>
      <label for="advisor">Advisor</label>
      <select id="advisor" name="advisor" required><option value="">Select advisor</option><?php foreach($advisors as $adv): ?><option value="<?= e($adv['id']) ?>"><?= e($adv['name']) ?></option><?php endforeach; ?></select>
      <div class="form-grid">
        <div><label for="date">Date</label><input id="date" name="date" type="date" required></div>
        <div><label for="time">Time (00 or 30 minutes · <?= e(date_default_timezone_get()) ?>)</label><input id="time" name="time" type="time" step="1800" required></div>
      </div>
      <label>Format<select name="type"><option>Online</option><option>On campus</option></select></label><button type="submit">Request appointment</button>
    </form>
  </section><?php endif; ?>
</div>
<?php include 'footer.php'; ?>