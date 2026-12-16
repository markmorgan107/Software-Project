<?php
$pageTitle = 'Advising Requests';
include 'header.php';

// 🛑 SECURITY CHECK: Students only
if ($role !== 'student') {
    echo "<div class='card'><h2 style='color:red;'>Access Denied. Students only.</h2><a href='index.php' class='btn-logout'>Go back</a></div>";
    include 'footer.php';
    exit;
}
?>
<div class="page-head"><span class="eyebrow">Student</span><h1>Advising requests</h1></div>
<div class="grid two">
  <section class="card">
    <h2>Request status</h2>
    <div class="list-item"><div><strong>Course registration advice</strong><span>October 15, 2026</span></div><span class="pill">In review</span></div>
    <div class="list-item"><div><strong>Elective requirements</strong><span>September 29, 2026</span></div><span class="pill success">Answered</span></div>
  </section>
  <section class="card">
    <h2>New advising request</h2>
    <?php demo_notice('Advising request'); ?>
    <form method="post" action="requests.php">
      <label for="topic">Topic</label>
      <select id="topic" name="topic" required><option value="">Select topic</option><option>Course selection</option><option>Graduation requirements</option><option>Other</option></select>
      <label for="subject">Subject</label><input id="subject" name="subject" required>
      <label for="details">Your question</label><textarea id="details" name="details" rows="5" required></textarea>
      <button type="submit">Submit request</button>
    </form>
  </section>
</div>
<?php include 'footer.php'; ?>