<?php
$pageTitle = 'Virtual Advising Room';
include 'header.php';

$partner=$role==='student'?$room['advisor']:$room['student_name'];
?>
<div class="page-head"><span class="eyebrow">Live Session</span><h1>Virtual Advising Room</h1><p>Meeting with <?= e($partner) ?></p></div>

<div class="video-container" data-role="<?= $role ?>" data-id="<?= $target ?>">
    <div class="video-main">
        <div class="video-placeholder">
            <div class="pulse-circle"></div>
            <h2><?= e($partner) ?></h2>
            <p><span id="connection">Direct video or temporary server relay · Join with camera and microphone</span></p>
            <button id="connect">Join meeting</button>
            <video id="remote" autoplay playsinline style="width:100%;height:380px;object-fit:cover;border-radius:12px;display:block;"></video>
            <video id="local" autoplay playsinline muted style="position:absolute;right:16px;bottom:84px;width:160px;height:110px;object-fit:cover;border-radius:10px;border:2px solid rgba(255,255,255,0.4);background:#0f172a;"></video>
        </div>
        <div class="video-controls">
            <button class="btn-icon" id="audio" title="audio">🎤</button>
            <button class="btn-icon" id="video" title="video">📷</button>
            <button class="btn-icon" id="share" title="share">💻</button>
            <a href="appointments.php" class="btn-icon danger" style="text-decoration:none; display:grid;">📞</a>
        </div>
    </div>
    <div class="video-sidebar">
        <h2>Session Notes</h2>
        <p class="muted">Private notes are available in your appointment list.</p>
        <form method="post"><?php csrf(); ?><textarea name="body" placeholder="Type meeting notes here..." rows="8"><?= e($private) ?></textarea>
        <button type="submit" style="width:100%;">Save to Record</button></form>
    </div>
</div>
<script src="room.js"></script>
<?php include 'footer.php'; ?>