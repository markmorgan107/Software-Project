<?php
$pageTitle = 'Admin Dashboard';
include 'header.php';

// 🛑 SECURITY CHECK: Admins only
if ($role !== 'admin') {
    echo "<div class='card'><h2 style='color:red;'>Access Denied. Admins only.</h2><a href='index.php' class='btn-logout'>Go back</a></div>";
    include 'footer.php';
    exit;
}

// 1. Initialize Sample Data in Session (Simulating a Database)
if (!isset($_SESSION['sys_students'])) {
    $_SESSION['sys_students'] = [
        ['id' => '20240158', 'name' => 'Maya Hassan', 'major' => 'Computer Science', 'gpa' => '3.42'],
        ['id' => '20240211', 'name' => 'Omar Saleh', 'major' => 'Information Systems', 'gpa' => '2.18']
    ];
    $_SESSION['sys_advisors'] = [
        ['id' => 'ADV101', 'name' => 'Dr. Nadia Farouk', 'dept' => 'Computer Science'],
        ['id' => 'ADV102', 'name' => 'Dr. Karim Nasser', 'dept' => 'Information Systems']
    ];
    $_SESSION['sys_courses'] = [
        ['code' => 'CS101', 'title' => 'Intro to Programming', 'credits' => 3],
        ['code' => 'CS310', 'title' => 'Database Systems', 'credits' => 3]
    ];
}

$actionMessage = "";

// 2. Handle Form Submissions (PHP Form Processing)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    
    // Add Student
    if ($_POST['action'] === 'add_student') {
        $_SESSION['sys_students'][] = [
            'id' => $_POST['id'],
            'name' => $_POST['name'],
            'major' => $_POST['major'],
            'gpa' => $_POST['gpa']
        ];
        $actionMessage = "Student '" . e($_POST['name']) . "' added successfully!";
    }
    
    // Delete Student
    if ($_POST['action'] === 'delete_student') {
        $index = $_POST['index'];
        unset($_SESSION['sys_students'][$index]);
        $_SESSION['sys_students'] = array_values($_SESSION['sys_students']); // Re-index array
        $actionMessage = "Student removed successfully!";
    }

    // Add Advisor
    if ($_POST['action'] === 'add_advisor') {
        $_SESSION['sys_advisors'][] = [
            'id' => $_POST['id'],
            'name' => $_POST['name'],
            'dept' => $_POST['dept']
        ];
        $actionMessage = "Advisor '" . e($_POST['name']) . "' registered successfully!";
    }

    // Delete Advisor
    if ($_POST['action'] === 'delete_advisor') {
        $index = $_POST['index'];
        unset($_SESSION['sys_advisors'][$index]);
        $_SESSION['sys_advisors'] = array_values($_SESSION['sys_advisors']);
        $actionMessage = "Advisor removed successfully!";
    }

    // Add Course
    if ($_POST['action'] === 'add_course') {
        $_SESSION['sys_courses'][] = [
            'code' => strtoupper($_POST['code']),
            'title' => $_POST['title'],
            'credits' => $_POST['credits']
        ];
        $actionMessage = "Course '" . e($_POST['code']) . "' added successfully!";
    }

    // Delete Course
    if ($_POST['action'] === 'delete_course') {
        $index = $_POST['index'];
        unset($_SESSION['sys_courses'][$index]);
        $_SESSION['sys_courses'] = array_values($_SESSION['sys_courses']);
        $actionMessage = "Course removed successfully!";
    }
}
?>

<div class="page-head">
  <span class="eyebrow">Administration</span>
  <h1>System Management Console</h1>
</div>

<?php if ($actionMessage): ?>
  <div class="notice" style="background:#eff6ff; border-color:#3b82f6; color:#1e40af;">
    <strong>Success:</strong> <?= e($actionMessage) ?>
  </div>
<?php endif; ?>

<div class="grid three">
  <div class="card stat"><span>Total Students</span><strong><?= count($_SESSION['sys_students']) ?></strong><small>Enrolled</small></div>
  <div class="card stat"><span>Faculty Advisors</span><strong><?= count($_SESSION['sys_advisors']) ?></strong><small>Active</small></div>
  <div class="card stat"><span>Active Courses</span><strong><?= count($_SESSION['sys_courses']) ?></strong><small>In Catalog</small></div>
</div>

<div class="grid two">
  <!-- STUDENT MANAGEMENT -->
  <section class="card">
    <h2>Add New Student</h2>
    <form method="POST" action="admin-dashboard.php">
      <input type="hidden" name="action" value="add_student">
      <label>Student ID</label>
      <input type="text" name="id" required placeholder="e.g. 20240999">
      <label>Full Name</label>
      <input type="text" name="name" required placeholder="e.g. Layla Ahmed">
      <label>Major</label>
      <select name="major" required>
        <option>Computer Science</option>
        <option>Information Systems</option>
      </select>
      <label>GPA</label>
      <input type="number" step="0.01" name="gpa" required placeholder="3.50">
      <button type="submit">+ Enroll Student</button>
    </form>
  </section>

  <section class="card">
    <h2>Student Directory</h2>
    <div class="table-wrap">
      <table>
        <thead><tr><th>ID</th><th>Name</th><th>Major</th><th>GPA</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach ($_SESSION['sys_students'] as $index => $s): ?>
            <tr>
              <td><?= e($s['id']) ?></td>
              <td><strong><?= e($s['name']) ?></strong></td>
              <td><?= e($s['major']) ?></td>
              <td><?= e($s['gpa']) ?></td>
              <td>
                <form method="POST" action="admin-dashboard.php" style="margin:0;">
                  <input type="hidden" name="action" value="delete_student">
                  <input type="hidden" name="index" value="<?= $index ?>">
                  <button type="submit" style="background:#ef4444; padding:5px 10px; font-size:12px; margin:0;">Remove</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>

<div class="grid two">
  <!-- ADVISOR MANAGEMENT -->
  <section class="card">
    <h2>Register Advisor</h2>
    <form method="POST" action="admin-dashboard.php">
      <input type="hidden" name="action" value="add_advisor">
      <label>Faculty ID</label>
      <input type="text" name="id" required placeholder="e.g. ADV103">
      <label>Full Name</label>
      <input type="text" name="name" required placeholder="e.g. Dr. Hisham">
      <label>Department</label>
      <select name="dept" required>
        <option>Computer Science</option>
        <option>Information Systems</option>
      </select>
      <button type="submit">+ Register Advisor</button>
    </form>
  </section>

  <section class="card">
    <h2>Advisor Roster</h2>
    <div class="table-wrap">
      <table>
        <thead><tr><th>ID</th><th>Name</th><th>Dept</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach ($_SESSION['sys_advisors'] as $index => $a): ?>
            <tr>
              <td><?= e($a['id']) ?></td>
              <td><strong><?= e($a['name']) ?></strong></td>
              <td><?= e($a['dept']) ?></td>
              <td>
                <form method="POST" action="admin-dashboard.php" style="margin:0;">
                  <input type="hidden" name="action" value="delete_advisor">
                  <input type="hidden" name="index" value="<?= $index ?>">
                  <button type="submit" style="background:#ef4444; padding:5px 10px; font-size:12px; margin:0;">Remove</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>

<div class="grid two">
  <!-- COURSE MANAGEMENT -->
  <section class="card">
    <h2>Create Course</h2>
    <form method="POST" action="admin-dashboard.php">
      <input type="hidden" name="action" value="add_course">
      <label>Course Code</label>
      <input type="text" name="code" required placeholder="e.g. CS410">
      <label>Title</label>
      <input type="text" name="title" required placeholder="e.g. AI">
      <label>Credits</label>
      <input type="number" name="credits" required value="3">
      <button type="submit">+ Add Course</button>
    </form>
  </section>

  <section class="card">
    <h2>Course Catalog</h2>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Code</th><th>Title</th><th>Credits</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach ($_SESSION['sys_courses'] as $index => $c): ?>
            <tr>
              <td><strong><?= e($c['code']) ?></strong></td>
              <td><?= e($c['title']) ?></td>
              <td><?= e($c['credits']) ?></td>
              <td>
                <form method="POST" action="admin-dashboard.php" style="margin:0;">
                  <input type="hidden" name="action" value="delete_course">
                  <input type="hidden" name="index" value="<?= $index ?>">
                  <button type="submit" style="background:#ef4444; padding:5px 10px; font-size:12px; margin:0;">Remove</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>

<?php include 'footer.php'; ?>