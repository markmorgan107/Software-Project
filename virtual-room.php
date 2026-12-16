<?php
$pageTitle = 'Virtual Advising Room';
include 'header.php';

if ($role !== 'student') {
    echo "<div class='card'><h2 style='color:red;'>Access Denied. Students only.</h2><a href='index.php' class='btn-logout'>Go back</a></div>";
    include 'footer.php';
    exit;
}
?>
<div class="page-head"><span class="eyebrow">Live Session</span><h1>Virtual Advising Room</h1><p>Connected with Dr. Nadia Farouk</p></div>

<div class="video-container">
    <div class="video-main">
        <div class="video-placeholder">
            <div class="pulse-circle"></div>
            <h2>Dr. Nadia Farouk</h2>
            <p>Camera connected · Encrypted</p>
        </div>
        <div class="video-controls">
            <button class="btn-icon">🎤</button>
            <button class="btn-icon">📷</button>
            <button class="btn-icon">💻</button>
            <a href="appointments.php" class="btn-icon danger" style="text-decoration:none; display:grid;">📞</a>
        </div>
    </div>
    <div class="video-sidebar">
        <h2>Session Notes</h2>
        <p class="muted">Notes typed here are for your reference and are not saved.</p>
        <textarea placeholder="Type meeting notes here..." rows="8"></textarea>
        <button type="button" style="width:100%;">Save to Record</button>
    </div>
</div>
<?php include 'footer.php'; ?>