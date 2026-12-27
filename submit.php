<?php
session_start();
require_once __DIR__ . '/db.php';

// Redirect direct GET access back to the registration form
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

date_default_timezone_set('Asia/Kolkata');

function clean(string $value): string {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

// Collect & sanitize fields
$fullName   = clean($_POST['full_name'] ?? '');
$email      = clean($_POST['email'] ?? '');
$phone      = clean($_POST['phone'] ?? '');
$dob        = clean($_POST['dob'] ?? '');
$gender     = clean($_POST['gender'] ?? '');
$bloodGroup = clean($_POST['blood_group'] ?? 'Not specified');
if ($bloodGroup === '') $bloodGroup = 'Not specified';

$usn        = clean($_POST['usn'] ?? '');
$program    = clean($_POST['program'] ?? '');
$semester   = clean($_POST['semester'] ?? '');
$college    = clean($_POST['college'] ?? '');
$cgpa       = clean($_POST['cgpa'] ?? '');

$track      = clean($_POST['track'] ?? 'Full-Stack Web Development');
$mode       = clean($_POST['mode'] ?? 'Hybrid');
$rawSkills  = $_POST['skills'] ?? [];
$skills     = is_array($rawSkills) ? array_map('clean', $rawSkills) : [];

$city       = clean($_POST['city'] ?? '');
$address    = clean($_POST['address'] ?? '');
$sop        = clean($_POST['sop'] ?? '');
$agree      = isset($_POST['agree_terms']) ? 'Accepted' : '';

// Server-side validation
$errors = [];
if ($fullName === '') $errors[] = 'Full Name is required.';
if ($email === '' || !filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid Email Address is required.';
if (strlen(preg_replace('/\D/', '', $_POST['phone'] ?? '')) < 10) $errors[] = 'A valid 10-digit Mobile Number is required.';
if ($dob === '') $errors[] = 'Date of Birth is required.';
if ($gender === '') $errors[] = 'Gender is required.';
if ($usn === '') $errors[] = 'USN / Roll Number is required.';
if ($program === '') $errors[] = 'Program / Degree is required.';
if ($semester === '') $errors[] = 'Current Semester is required.';
if ($college === '') $errors[] = 'College / Institution is required.';
if ($cgpa === '' || !is_numeric($_POST['cgpa']) || (float)$_POST['cgpa'] < 0 || (float)$_POST['cgpa'] > 10) {
    $errors[] = 'CGPA must be a number between 0 and 10.';
}
if ($city === '') $errors[] = 'City & State is required.';
if ($address === '') $errors[] = 'Permanent Address is required.';
if ($sop === '') $errors[] = 'Short Statement of Purpose is required.';
if ($agree !== 'Accepted') $errors[] = 'You must accept the declaration checkbox.';

// Generate Reference ID & Timestamp
$refId = 'REG-' . date('Y') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
$submittedAt = date('d M Y, h:i A') . ' IST';

// Optional lightweight JSON persistence (safely ignored if host filesystem is read-only)
if (empty($errors)) {
    $storageFile = __DIR__ . '/data/submissions.json';
    $record = [
        'ref_id'       => $refId,
        'submitted_at' => $submittedAt,
        'full_name'    => $fullName,
        'email'        => $email,
        'phone'        => $phone,
        'dob'          => $dob,
        'gender'       => $gender,
        'blood_group'  => $bloodGroup,
        'usn'          => $usn,
        'program'      => $program,
        'semester'     => $semester,
        'college'      => $college,
        'cgpa'         => $cgpa,
        'track'        => $track,
        'mode'         => $mode,
        'skills'       => $skills,
        'city'         => $city,
        'address'      => $address,
        'sop'          => $sop,
    ];
    insertSubmission($record);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo empty($errors) ? 'Application Submitted — ' . $refId : 'Validation Error'; ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
  <div class="workspace-shell">
    <!-- Floating Waybar Top Bar -->
    <header class="waybar no-print">
      <div class="waybar-group">
        <span class="wb-pill wb-brand">
          <span class="wb-dot" aria-hidden="true"></span>
          hypr::reg-portal
        </span>
        <span class="wb-pill wb-status-green">
          <?php echo empty($errors) ? '200 OK · Confirmed' : '422 · Fix Inputs'; ?>
        </span>
      </div>

      <div class="waybar-group">
        <a href="index.php" class="wb-pill" style="background:#FFFFFF;">← Back to Form</a>
        <a href="submissions.php" class="wb-pill" style="background:var(--grass-soft); border-color:#B9DEC8; color:var(--grass-dark); font-weight:600;">View Database</a>
        <span class="wb-pill wb-clock" id="wb-clock">00:00:00</span>
      </div>
    </header>

    <?php if (!empty($errors)): ?>
      <section class="tile tile-anim">
        <div class="tile-bar">
          <div class="tile-bar-left">
            <span class="window-dots" aria-hidden="true">
              <span class="dot-sun"></span><span class="dot-grass"></span><span class="dot-sky"></span>
            </span>
            <span class="tile-title">workspace://validation-error</span>
          </div>
          <span class="tile-badge badge-sun">Action Needed</span>
        </div>
        <div class="tile-body">
          <div class="alert-error">
            <strong>Your submission could not be processed:</strong>
            <ul style="margin:8px 0 0 18px;">
              <?php foreach ($errors as $err): ?>
                <li><?php echo $err; ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
          <div style="margin-top:18px;">
            <a href="index.php" class="btn btn-primary">Return to Form</a>
          </div>
        </div>
      </section>
    <?php else: ?>
      <!-- Success Confirmation Banner Tile -->
      <section class="tile tile-anim">
        <div class="tile-bar">
          <div class="tile-bar-left">
            <span class="window-dots" aria-hidden="true">
              <span class="dot-sun"></span><span class="dot-grass"></span><span class="dot-sky"></span>
            </span>
            <span class="tile-title">workspace://confirmation-receipt</span>
          </div>
          <span class="tile-badge badge-grass">Submission Successful</span>
        </div>
        <div class="tile-body success-hero">
          <div class="success-badge-wrap">
            <div class="check-circle mag-icon" aria-hidden="true">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round">
                <path id="check-path" d="M20 6 9 17l-5-5" />
              </svg>
            </div>
            <div>
              <h1 class="hero-title" style="font-size:clamp(1.5rem,2.6vw,2rem);">
                Registration <span class="serif-em" style="color:var(--grass);">Confirmed</span>
              </h1>
              <p style="font-size:0.88rem; color:var(--ink-secondary); margin-top:4px;">
                Thank you, <strong><?php echo $fullName; ?></strong>. Your formatted application record was processed by PHP on <?php echo $submittedAt; ?>.
              </p>
            </div>
          </div>
          <div class="ref-box">
            <small>Reference ID</small>
            <strong><?php echo $refId; ?></strong>
          </div>
        </div>
      </section>

      <!-- Formatted Tiled Summary -->
      <div class="tiling-grid">
        <section class="tile tile-anim">
          <div class="tile-bar">
            <div class="tile-bar-left">
              <span class="window-dots" aria-hidden="true">
                <span class="dot-sun"></span><span class="dot-grass"></span><span class="dot-sky"></span>
              </span>
              <span class="tile-title">01 · Personal Details</span>
            </div>
            <span class="tile-badge badge-sky">Identity</span>
          </div>
          <div class="tile-body">
            <table class="summary-table">
              <tr><th>Full Name</th><td><strong><?php echo $fullName; ?></strong></td></tr>
              <tr><th>Email Address</th><td><?php echo $email; ?></td></tr>
              <tr><th>Mobile Number</th><td><?php echo $phone; ?></td></tr>
              <tr><th>Date of Birth</th><td><?php echo $dob; ?></td></tr>
              <tr><th>Gender</th><td><?php echo $gender; ?></td></tr>
              <tr><th>Blood Group</th><td><?php echo $bloodGroup; ?></td></tr>
            </table>
          </div>
        </section>

        <section class="tile tile-anim">
          <div class="tile-bar">
            <div class="tile-bar-left">
              <span class="window-dots" aria-hidden="true">
                <span class="dot-sun"></span><span class="dot-grass"></span><span class="dot-sky"></span>
              </span>
              <span class="tile-title">02 · Academic Record</span>
            </div>
            <span class="tile-badge badge-grass">Academics</span>
          </div>
          <div class="tile-body">
            <table class="summary-table">
              <tr><th>USN / Roll No.</th><td><strong><?php echo $usn; ?></strong></td></tr>
              <tr><th>Program</th><td><?php echo $program; ?></td></tr>
              <tr><th>Semester</th><td><?php echo $semester; ?></td></tr>
              <tr><th>College</th><td><?php echo $college; ?></td></tr>
              <tr><th>CGPA</th><td><strong><?php echo $cgpa; ?></strong> / 10.0</td></tr>
            </table>
          </div>
        </section>

        <section class="tile tile-anim tile-span-2">
          <div class="tile-bar">
            <div class="tile-bar-left">
              <span class="window-dots" aria-hidden="true">
                <span class="dot-sun"></span><span class="dot-grass"></span><span class="dot-sky"></span>
              </span>
              <span class="tile-title">03 · Track, Address &amp; Statement</span>
            </div>
            <span class="tile-badge badge-sun">Summary</span>
          </div>
          <div class="tile-body">
            <table class="summary-table">
              <tr><th>Primary Track</th><td><strong><?php echo $track; ?></strong></td></tr>
              <tr><th>Attendance Mode</th><td><?php echo $mode; ?></td></tr>
              <tr>
                <th>Selected Skills</th>
                <td>
                  <?php if (!empty($skills)): ?>
                    <div class="skill-pill-list">
                      <?php foreach ($skills as $sk): ?>
                        <span class="skill-pill"><?php echo $sk; ?></span>
                      <?php endforeach; ?>
                    </div>
                  <?php else: ?>
                    <span style="color:var(--ink-muted);">None selected</span>
                  <?php endif; ?>
                </td>
              </tr>
              <tr><th>City &amp; State</th><td><?php echo $city; ?></td></tr>
              <tr><th>Permanent Address</th><td><?php echo $address; ?></td></tr>
              <tr><th>Statement of Purpose</th><td><?php echo nl2br($sop); ?></td></tr>
              <tr><th>Declaration</th><td><span class="skill-pill"><?php echo $agree; ?></span></td></tr>
            </table>

            <div class="submit-bar no-print" style="margin-top:22px;">
              <a href="index.php" class="btn btn-secondary">← Submit Another</a>
              <a href="submissions.php" class="btn btn-secondary">View All Submissions</a>
              <button type="button" class="btn btn-primary" data-action="print">
                Print / Save PDF Receipt
              </button>
            </div>
          </div>
        </section>
      </div>
    <?php endif; ?>
  </div>

  <div id="toast" class="toast" role="status" aria-live="polite"></div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" crossorigin="anonymous"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.2/anime.min.js" crossorigin="anonymous"></script>
  <script src="js/main.js"></script>
</body>
</html>
