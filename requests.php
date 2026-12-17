<?php
$pageTitle = 'Advising Requests';
include 'header.php';

?>
<div class="page-head"><span class="eyebrow"><?= e($peer['name']) ?></span><h1>Advising requests</h1></div>
<div class="grid two">
  <section class="card">
    <h2>Request status</h2>
    <?php foreach($tickets as $t): ?>
    <div class="list-item"><div><strong><?= e($t['subject']) ?></strong><span><?= e($t['created'].' · '.$t['topic']) ?></span>
    <p><?= nl2br(e($t['details'])) ?></p><span class="pill"><?= $t['answer']===null?'In review':'Answered' ?></span>
    <p><?= nl2br(e($t['answer'])) ?></p>
    <?php if($role==='advisor' && $t['answer']===null): ?><form method="post"><?php csrf(); ?>
    <input name="ticket" type="hidden" value="<?= $t['id'] ?>"><textarea name="answer" required aria-label="Answer"></textarea><button>Answer</button></form><?php endif; ?>
    </div></div><?php endforeach; ?>
  </section>
  <?php if($role==='student'): ?>
  <section class="card">
    <h2>New advising request</h2>
    
    <form method="post" ><?php csrf(); ?>
      <label for="topic">Topic</label>
      <select id="topic" name="topic" required><option value="">Select topic</option><option>Course selection</option><option>Graduation requirements</option><option>Academic policies</option><option>Other</option></select>
      <label for="subject">Subject</label><input id="subject" name="subject" required>
      <label for="details">Your question</label><textarea id="details" name="details" rows="5" required></textarea>
      <button type="submit">Submit request</button>
    </form>
  </section><?php endif; ?>
</div>
<?php include 'footer.php'; ?>