<?php
$pageTitle = 'Messages';
include 'header.php';

?>
<div class="page-head"><span class="eyebrow"><?= e($peer['name']) ?></span><h1>Messages</h1></div>
<div class="grid two">
  <section class="card">
    <h2>Conversation</h2>
    <?php foreach($thread as $m): ?>
    <div class="message <?= $m['sender']===$uid?'outgoing':'' ?>"><small><?= e($m['name'].' · '.$m['created']) ?></small><strong><?= e($m['subject']) ?></strong><p><?= nl2br(e($m['message'])) ?></p></div>
    <?php endforeach; ?>
  </section>
  <section class="card">
    <h2>Write a message</h2>
    
    <form method="post" ><?php csrf(); ?>
      <label for="recipient">To</label><select id="recipient" name="recipient" required><option><?= e($peer['name']) ?></option></select>
      <label for="subject">Subject</label><input id="subject" name="subject" required>
      <label for="message">Message</label><textarea id="message" name="message" rows="6" required></textarea>
      <button type="submit">Send message</button>
    </form>
  </section>
</div>
<?php include 'footer.php'; ?>