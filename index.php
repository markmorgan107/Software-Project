<?php $pageTitle='Welcome & Login'; include 'header.php'; ?>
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

        <form method="post" action="index.php"><?php csrf(); ?>
            <label for="role">Select Role</label>
            <select id="role" name="role" required>
                <option value="student">Student</option>
                <option value="advisor">Advisor</option>
                <option value="admin">Admin</option>
            </select>
            <label for="username">University ID</label>
            <input type="text" id="username" name="username" required>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            <button type="submit">Log In</button>
        </form>
    </section>

    <section class="card tinted">
        <h2>Account access</h2><p>Choose your role and enter the ID and password issued by your administrator.</p>
    </section>
</div>
<?php include 'footer.php'; ?>