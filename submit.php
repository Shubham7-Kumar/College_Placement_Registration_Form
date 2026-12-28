<?php
require 'db.php';

function clean($value) {
    return trim($value);
}

function show($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Read and check the values sent by the form.
$fullName = clean($_POST['full_name'] ?? '');
$usn = strtoupper(clean($_POST['usn'] ?? ''));
$email = clean($_POST['email'] ?? '');
$phone = clean($_POST['phone'] ?? '');
$branch = clean($_POST['branch'] ?? '');
$cgpa = filter_var($_POST['cgpa'] ?? '', FILTER_VALIDATE_FLOAT);
$backlogs = filter_var($_POST['backlogs'] ?? '', FILTER_VALIDATE_INT);
$skills = clean($_POST['skills'] ?? '');
$roles = $_POST['roles'] ?? [];
$allowedRoles = ['Software Development', 'Data and Analytics', 'Web Development', 'Networking and Cybersecurity', 'Design and Product', 'Other'];
if (!is_array($roles)) $roles = [];
$roles = array_values(array_intersect($allowedRoles, $roles));
$otherRole = clean($_POST['other_role'] ?? '');
$errors = [];

if ($fullName === '' || strlen($fullName) > 100) $errors[] = 'Enter a valid full name.';
if ($usn === '' || strlen($usn) > 20) $errors[] = 'Enter a valid USN.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) $errors[] = 'Enter a valid email address.';
if (!preg_match('/^[0-9+()\-\s]{8,15}$/', $phone)) $errors[] = 'Enter a valid phone number.';
if ($branch === '' || strlen($branch) > 100) $errors[] = 'Select a branch.';
if ($cgpa === false || $cgpa < 0 || $cgpa > 10) $errors[] = 'Enter a CGPA between 0 and 10.';
if ($backlogs === false || $backlogs < 0) $errors[] = 'Enter a valid backlog count.';
if (count($roles) === 0) $errors[] = 'Choose at least one preferred role.';
if (in_array('Other', $roles, true) && ($otherRole === '' || strlen($otherRole) > 80)) $errors[] = 'Enter the role you have in mind (80 characters or fewer).';
if (strlen($skills) > 1000) $errors[] = 'Skills must be 1,000 characters or fewer.';
if (($_POST['consent'] ?? '') !== 'yes') $errors[] = 'Please confirm the declaration.';

// Accept a small PDF resume and save it in storage/uploads.
$resumeName = '';
if (!isset($_FILES['resume']) || $_FILES['resume']['error'] !== UPLOAD_ERR_OK) {
    $errors[] = 'Please upload your resume.';
} else {
    $resume = $_FILES['resume'];
    $extension = strtolower(pathinfo($resume['name'], PATHINFO_EXTENSION));
    $fileInfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $fileInfo->file($resume['tmp_name']);
    if ($resume['size'] > 2 * 1024 * 1024 || $extension !== 'pdf' || $mimeType !== 'application/pdf') {
        $errors[] = 'Resume must be a PDF file no larger than 2 MB.';
    }
}

if (count($errors) > 0) {
    http_response_code(400);
    ?>
    <!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Check your application</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="style.css" rel="stylesheet"><link href="result.css" rel="stylesheet"></head><body><nav class="navbar navbar-dark site-nav"><div class="container"><a class="navbar-brand fw-bold" href="index.html"><span class="brand-mark">C</span> CampusLaunch</a></div></nav><main class="container py-5"><div class="result-card"><div class="section-kicker">APPLICATION NOT SUBMITTED</div><h1 class="result-title">Please check these details</h1><p class="text-muted">We could not save your registration yet.</p><ul class="error-list"><?php foreach ($errors as $error) { ?><li><?php echo show($error); ?></li><?php } ?></ul><a class="btn submit-btn" href="index.html">Return to the form</a></div></main></body></html>
    <?php
    exit;
}

// Create a unique file name so one student's resume cannot overwrite another's.
$uploadFolder = __DIR__ . '/storage/uploads/';
if (!is_dir($uploadFolder) && !mkdir($uploadFolder, 0755, true)) {
    die('Could not create the resume upload folder.');
}
$resumeName = uniqid('resume_', true) . '.pdf';
if (!move_uploaded_file($_FILES['resume']['tmp_name'], $uploadFolder . $resumeName)) {
    die('Could not save the resume. Check folder permissions.');
}

// Keep checkbox selections together as a comma-separated list in the database.
if (in_array('Other', $roles, true)) {
    $roles[array_search('Other', $roles, true)] = 'Other: ' . $otherRole;
}
$rolesText = implode(', ', $roles);
$stmt = $conn->prepare('INSERT INTO placement_applications (full_name, usn, email, phone, branch, cgpa, backlogs, roles, skills, resume_file) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
if (!$stmt) {
    die('Could not prepare the database query. Check database.sql and db.php.');
}
$stmt->bind_param('sssssdisss', $fullName, $usn, $email, $phone, $branch, $cgpa, $backlogs, $rolesText, $skills, $resumeName);
if (!$stmt->execute()) {
    unlink($uploadFolder . $resumeName);
    die('Could not save the application in the database.');
}
$applicationId = $stmt->insert_id;
$stmt->close();
// Fetch the saved row back from MySQL for the confirmation page.
$applicationResult = $conn->query('SELECT * FROM placement_applications WHERE id = ' . (int)$applicationId);
if (!$applicationResult || $applicationResult->num_rows !== 1) {
    die('Application was saved, but could not be retrieved.');
}
$application = $applicationResult->fetch_assoc();
$conn->close();
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Registration submitted | CampusLaunch</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="style.css" rel="stylesheet"><link href="result.css" rel="stylesheet"></head>
<body><nav class="navbar navbar-dark site-nav"><div class="container"><a class="navbar-brand fw-bold" href="index.html"><span class="brand-mark">C</span> CampusLaunch</a><span class="nav-note">PLACEMENT CELL · 2026</span></div></nav>
<main class="container result-wrap"><div class="result-card"><div class="success-icon">✓</div><div class="section-kicker">REGISTRATION RECEIVED</div><h1 class="result-title">You’re on your way, <?php echo show($application['full_name']); ?>.</h1><p class="result-intro">Your placement registration has been saved. Here is the record retrieved from the database.</p>
  <div class="application-id">APPLICATION ID <strong>#<?php echo (int)$applicationId; ?></strong></div>
  <div class="details-grid">
    <div class="detail"><span>Full name</span><strong><?php echo show($application['full_name']); ?></strong></div>
    <div class="detail"><span>USN</span><strong><?php echo show($application['usn']); ?></strong></div>
    <div class="detail"><span>Email</span><strong><?php echo show($application['email']); ?></strong></div>
    <div class="detail"><span>Phone</span><strong><?php echo show($application['phone']); ?></strong></div>
    <div class="detail"><span>Branch</span><strong><?php echo show($application['branch']); ?></strong></div>
    <div class="detail"><span>CGPA</span><strong><?php echo show(number_format((float)$application['cgpa'], 2)); ?></strong></div>
    <div class="detail"><span>Active backlogs</span><strong><?php echo (int)$application['backlogs']; ?></strong></div>
    <div class="detail"><span>Preferred roles</span><strong><?php echo show($application['roles']); ?></strong></div>
    <div class="detail detail-wide"><span>Skills</span><strong><?php echo $application['skills'] !== '' ? nl2br(show($application['skills'])) : 'Not provided'; ?></strong></div>
    <div class="detail detail-wide"><span>Resume</span><strong>PDF attached · <a class="resume-download" href="storage/uploads/<?php echo rawurlencode(basename($application['resume_file'])); ?>" download>Download your uploaded resume</a></strong></div>
  </div><a href="index.html" class="btn submit-btn">Back to registration</a>
</div></main><footer><div class="container"><span>CampusLaunch</span><span>College Placement Registration · 2026</span></div></footer></body></html>
