<?php
// data.php - Centralized sample data

function e($value) { 
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); 
}

function demo_notice($label) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        echo '<div class="notice" role="status"><strong>Demo confirmation:</strong> ' . e($label) . ' was submitted for this presentation only. No information was saved.</div>';
    }
}

$student = [
    'name' => 'Maya Hassan',
    'id' => '20240158',
    'major' => 'Computer Science',
    'year' => 'Year 3',
    'email' => 'maya.hassan@university.edu',
    'advisor' => 'Dr. Nadia Farouk',
    'gpa' => '3.42',
    'credits_earned' => 78,
    'credits_required' => 120
];

$courses = [
    ['code'=>'CS101', 'title'=>'Intro to Programming', 'credits'=>3, 'status'=>'Completed', 'grade'=>'A'],
    ['code'=>'MATH201', 'title'=>'Discrete Mathematics', 'credits'=>3, 'status'=>'Completed', 'grade'=>'B+'],
    ['code'=>'CS220', 'title'=>'Data Structures', 'credits'=>3, 'status'=>'Completed', 'grade'=>'A-'],
    ['code'=>'CS230', 'title'=>'Computer Networks', 'credits'=>3, 'status'=>'Completed', 'grade'=>'B'],
    ['code'=>'CS310', 'title'=>'Database Systems', 'credits'=>3, 'status'=>'Planned', 'grade'=>'-'],
    ['code'=>'CS320', 'title'=>'Software Engineering', 'credits'=>3, 'status'=>'Planned', 'grade'=>'-'],
    ['code'=>'CS410', 'title'=>'Graduation Project', 'credits'=>6, 'status'=>'Remaining', 'grade'=>'-']
];

$appointments = [
    ['id'=>'A1', 'date'=>'October 22, 2026', 'time'=>'11:00 AM', 'advisor'=>'Dr. Nadia Farouk', 'type'=>'Online', 'status'=>'Confirmed', 'link'=>'virtual-room.php'],
    ['id'=>'A2', 'date'=>'November 5, 2026', 'time'=>'1:30 PM', 'advisor'=>'Dr. Nadia Farouk', 'type'=>'On campus', 'status'=>'Pending', 'link'=>'']
];

$students = [
    ['id'=>'20240158', 'name'=>'Maya Hassan', 'major'=>'Computer Science', 'year'=>'Year 3', 'gpa'=>'3.42', 'risk'=>'Low'],
    ['id'=>'20240211', 'name'=>'Omar Saleh', 'major'=>'Information Systems', 'year'=>'Year 2', 'gpa'=>'2.18', 'risk'=>'High'],
    ['id'=>'20230127', 'name'=>'Lina Adel', 'major'=>'Computer Science', 'year'=>'Year 4', 'gpa'=>'3.76', 'risk'=>'Low']
];

// PHP SESSIONS FEATURE: Initialize announcements array in the session if it doesn't exist
if (!isset($_SESSION['announcements'])) {
    $_SESSION['announcements'] = [
        ['title' => 'Spring 2027 Registration', 'message' => 'Opens on November 1st. Book an appointment with your advisor to lift your hold.']
    ];
}
?>