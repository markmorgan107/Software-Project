<?php
$pageTitle = 'Appointments';
include 'header.php';

if ($role !== 'student') {
    echo "<div class='card'><h2 style='color:red;'>Access Denied. Students only.</h2><a href='index.php' class='btn-logout'>Go back</a></div>";
    include 'footer.php';
    exit;
}
?>
<div class="page-head"><span class="eyebrow">Student</span><h1>Advising appointments</h1></div>
<div class="grid two">
  <section class="card">
    <h2>Appointment list</h2>
    <?php foreach ($appointments as $a): ?>
      <div class="list-item" style="flex-wrap: wrap;">
        <div>
            <strong><?= e($a['date'] . ' · ' . $a['time']) ?></strong>
            <span><?= e($a['advisor'] . ' · ' . $a['type']) ?></span>
        </div>
        <div style="display:flex; gap:10px; align-items:center;">
            <span class="pill <?= strtolower($a['status'])==='confirmed'?'success':'' ?>"><?= e($a['status']) ?></span>
            <?php if ($a['link'] && strtolower($a['status']) === 'confirmed'): ?>
                <a href="<?= e($a['link']) ?>" class="btn-primary" style="padding: 6px 12px; font-size:12px;">Join Room</a>
            <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </section>
  <section class="card">
    <h2>Book an appointment</h2>
    <?php demo_notice('Appointment request'); ?>
    <form method="post" action="appointments.php">
      <label for="advisor">Advisor</label>
      <select id="advisor" name="advisor" required><option value="">Select advisor</option><option>Dr. Nadia Farouk</option><option>Dr. Karim Nasser</option></select>
      <div class="form-grid">
        <div><label for="date">Date</label><input id="date" name="date" type="date" required></div>
        <div><label for="time">Time</label><input id="time" name="time" type="time" required></div>
      </div>
      <button type="submit">Request appointment</button>
    </form>
  </section>
</div>
<?php include 'footer.php'; ?>