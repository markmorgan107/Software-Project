<?php
// If the user clicks "Home & Login", force a logout first to clear the session
if (isset($_GET['logout'])) {
    session_start();
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit;
}

$pageTitle = 'Welcome & Login';
include 'header.php';

// If already logged in, redirect to their specific dashboard
if ($role === 'student') { header("Location: student-dashboard.php"); exit; }
elseif ($role === 'advisor') { header("Location: advisor-dashboard.php"); exit; }
elseif ($role === 'admin') { header("Location: admin-dashboard.php"); exit; }

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $selectedRole = $_POST['role'];

    if ($selectedRole === 'student' && $username === 'student' && $password === '123') {
        $_SESSION['role'] = 'student';
        $_SESSION['name'] = 'Maya Hassan';
        header("Location: student-dashboard.php");
        exit;
    } 
    elseif ($selectedRole === 'advisor' && $username === 'advisor' && $password === '123') {
        $_SESSION['role'] = 'advisor';
        $_SESSION['name'] = 'Dr. Nadia Farouk';
        header("Location: advisor-dashboard.php");
        exit;
    } 
    elseif ($selectedRole === 'admin' && $username === 'admin' && $password === '123') {
        $_SESSION['role'] = 'admin';
        $_SESSION['name'] = 'System Admin';
        header("Location: admin-dashboard.php");
        exit;
    } 
    else {
        $error = "Invalid credentials. Please check your username and password.";
    }
}
?>

<div class="hero">
    <div>
        <span class="eyebrow">Academic support in one place</span>
        <h1>Your path, clearly planned.</h1>
        <p>Please log in to access your personalized portal.</p>
    </div>
</div>

<div class="grid two">
    <section class="card">
        <h2>Sign In</h2>
        <?php if ($error): ?>
            <div class="notice" style="background:#fee2e2; border-color:#ef4444; color:#991b1b;"><strong>Error:</strong> <?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" action="index.php">
            <label for="role">Select Role</label>
            <select id="role" name="role" required>
                <option value="student">Student</option>
                <option value="advisor">Advisor</option>
                <option value="admin">Admin</option>
            </select>
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            <button type="submit">Log In</button>
        </form>
    </section>

    <section class="card tinted">
        <h2>Presentation Guide</h2>
        <p>Use these simulated credentials:</p>
        <ul>
            <li><strong>Student:</strong> <code>student</code> / <code>123</code></li>
            <li><strong>Advisor:</strong> <code>advisor</code> / <code>123</code></li>
            <li><strong>Admin:</strong> <code>admin</code> / <code>123</code></li>
        </ul>
    </section>
</div>

<?php include 'footer.php'; ?>