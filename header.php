<?php
require_once 'data.php';
$pageTitle=$pageTitle??'CampusGuide';
$active=$page;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | CampusGuide</title>
    <link rel="stylesheet" href="style.css?v=<?= file_exists(__DIR__ . '/style.css') ? filemtime(__DIR__ . '/style.css') : time() ?>">
</head>
<body>

<header class="site-header">
    <div class="wrap header-inner">
        <a class="brand" href="index.php">
            <span class="brand-mark">C</span> CampusGuide
        </a>
        <div class="user-info">
            <?php if ($role !== 'guest'): ?>
                <span class="prototype">Logged in as: <strong><?= e($userName) ?></strong> (<?= e(ucfirst($role)) ?>)</span>
                <form method="post" action="logout.php"><?php csrf(); ?><button class="btn-logout">Logout</button></form>
            <?php else: ?>
                <span class="prototype">Academic Advising</span>
            <?php endif; ?>
        </div>
    </div>
</header>

<div class="wrap layout">
    <nav class="sidebar" aria-label="Main navigation">
        <div class="nav-label">Navigation</div>
        
        <?php if ($role === 'guest'): ?>
            <a class="<?= $active==='index.php'?'active':'' ?>" href="index.php">Home &amp; Login</a>
            
        <?php elseif ($role === 'student'): ?>
            <a class="<?= $active==='student-dashboard.php'?'active':'' ?>" href="student-dashboard.php">Dashboard</a>
            <a class="<?= $active==='student-profile.php'?'active':'' ?>" href="student-profile.php">Profile &amp; Record</a>
            <a class="<?= $active==='courses.php'?'active':'' ?>" href="courses.php">Courses &amp; Plan</a>
            <a class="<?= $active==='degree-progress.php'?'active':'' ?>" href="degree-progress.php">Degree Progress</a>
            <a class="<?= $active==='appointments.php'?'active':'' ?>" href="appointments.php">Appointments</a>
            <a class="<?= $active==='requests.php'?'active':'' ?>" href="requests.php">Advising Requests</a>
            <a class="<?= $active==='messages.php'?'active':'' ?>" href="messages.php">Messages</a>

        <?php elseif ($role === 'advisor'): ?>
            <a class="<?= $active==='advisor-dashboard.php'?'active':'' ?>" href="advisor-dashboard.php">Dashboard</a>
            <a class="<?= $active==='advisor-students.php'?'active':'' ?>" href="advisor-students.php">Student List</a>
            <a href="appointments.php">Appointments</a>

        <?php elseif ($role === 'admin'): ?>
            <a class="<?= $active==='admin-dashboard.php'?'active':'' ?>" href="admin-dashboard.php">Admin Dashboard</a>
        <?php endif; ?>
    </nav>

    <main id="main">
<?php if(!empty($notice)): ?><div class="notice" role="status"><?= e($notice) ?></div><?php endif; ?>
