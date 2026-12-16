<?php
$pageTitle = 'Messages';
include 'header.php';

// 🛑 SECURITY CHECK: Students only
if ($role !== 'student') {
    echo "<div class='card'><h2 style='color:red;'>Access Denied. Students only.</h2><a href='index.php' class='btn-logout'>Go back</a></div>";
    include 'footer.php';
    exit;
}
?>
<div class="page-head"><span class="eyebrow">Student</span><h1>Messages</h1></div>
<div class="grid two">
  <section class="card">
    <h2>Conversation</h2>
    <div class="message"><small>Dr. Nadia Farouk · October 14</small><p>Hello Maya, please bring your proposed Spring courses to our meeting.</p></div>
    <div class="message outgoing"><small>Maya Hassan · October 15</small><p>Thank you. I will prepare a semester plan before the appointment.</p></div>
  </section>
  <section class="card">
    <h2>Write a message</h2>
    <?php demo_notice('Message'); ?>
    <form method="post" action="messages.php">
      <label for="recipient">To</label><select id="recipient" name="recipient" required><option>Dr. Nadia Farouk</option><option>Academic Advising Office</option></select>
      <label for="subject">Subject</label><input id="subject" name="subject" required>
      <label for="message">Message</label><textarea id="message" name="message" rows="6" required></textarea>
      <button type="submit">Preview send</button>
    </form>
  </section>
</div>
<?php include 'footer.php'; ?>