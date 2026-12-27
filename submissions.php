<?php
session_start();
require_once __DIR__ . '/db.php';

function esc(string $v): string {
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}

// Handle Delete action (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_ref'])) {
    deleteSubmissionByRef(trim((string)$_POST['delete_ref']));
    header('Location: submissions.php?deleted=1');
    exit;
}

$records = getAllSubmissions();

// Handle CSV Export (GET ?export=csv)
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="student_registrations.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, [
        'Ref ID', 'Submitted At', 'Full Name', 'Email', 'Phone', 'DOB', 'Gender',
        'Blood Group', 'USN', 'Program', 'Semester', 'College', 'CGPA',
        'Track', 'Mode', 'Skills', 'City', 'Address', 'SOP'
    ]);
    foreach ($records as $row) {
        $skills = is_array($row['skills'] ?? null) ? implode(', ', $row['skills']) : ($row['skills'] ?? '');
        fputcsv($out, [
            $row['ref_id'] ?? '',
            $row['submitted_at'] ?? '',
            $row['full_name'] ?? '',
            $row['email'] ?? '',
            $row['phone'] ?? '',
            $row['dob'] ?? '',
            $row['gender'] ?? '',
            $row['blood_group'] ?? '',
            $row['usn'] ?? '',
            $row['program'] ?? '',
            $row['semester'] ?? '',
            $row['college'] ?? '',
            $row['cgpa'] ?? '',
            $row['track'] ?? '',
            $row['mode'] ?? '',
            $skills,
            $row['city'] ?? '',
            $row['address'] ?? '',
            $row['sop'] ?? '',
        ]);
    }
    fclose($out);
    exit;
}

$total = count($records);
$trackCounts = ['Full-Stack Web Development' => 0, 'Systems Programming' => 0, 'AI & Applied ML' => 0];
foreach ($records as $r) {
    $t = $r['track'] ?? '';
    if (isset($trackCounts[$t])) $trackCounts[$t]++;
}
$engine = getStorageEngine();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Database Viewer — Submitted Applications</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/style.css" />
  <style>
    .stats-row {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 12px;
      margin-top: 16px;
    }
    .stat-card {
      background: var(--bg-cream);
      border: 1.5px solid var(--border-tile);
      border-radius: var(--radius-md);
      padding: 13px 15px;
    }
    .stat-card small {
      display: block;
      font-family: var(--font-mono);
      font-size: 0.68rem;
      text-transform: uppercase;
      color: var(--ink-muted);
      letter-spacing: 0.05em;
    }
    .stat-card strong {
      display: block;
      font-size: 1.45rem;
      font-weight: 700;
      margin-top: 3px;
      color: var(--ink-primary);
    }
    .toolbar-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
      flex-wrap: wrap;
      margin-bottom: 16px;
    }
    .search-input {
      flex: 1;
      min-width: 240px;
      padding: 10px 14px;
      font-size: 0.88rem;
      background: var(--bg-cream);
      border: 1.5px solid var(--border-tile);
      border-radius: var(--radius-md);
      outline: none;
    }
    .search-input:focus {
      background: #FFFFFF;
      border-color: var(--sky);
      box-shadow: 0 0 0 3px rgba(43, 126, 201, 0.14);
    }
    .db-table-wrap {
      overflow-x: auto;
      border: 1px solid var(--border-tile);
      border-radius: var(--radius-md);
    }
    .db-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 0.85rem;
      min-width: 820px;
    }
    .db-table thead th {
      background: linear-gradient(90deg, rgba(228, 242, 252, 0.7), rgba(226, 244, 234, 0.6));
      padding: 11px 12px;
      text-align: left;
      font-family: var(--font-mono);
      font-size: 0.7rem;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: var(--ink-primary);
      border-bottom: 1.5px solid var(--border-tile);
      white-space: nowrap;
    }
    .db-table tbody td {
      padding: 11px 12px;
      border-bottom: 1px solid #E6ECE9;
      vertical-align: top;
      color: var(--ink-secondary);
    }
    .db-table tbody tr:hover td {
      background: #FAF8F2;
    }
    .db-table tbody tr:last-child td {
      border-bottom: none;
    }
    .row-actions {
      display: flex;
      gap: 6px;
      white-space: nowrap;
    }
    .btn-mini {
      padding: 5px 10px;
      font-size: 0.74rem;
      font-weight: 600;
      border-radius: 6px;
      border: 1px solid var(--border-tile);
      background: #FFFFFF;
      color: var(--ink-primary);
      cursor: pointer;
    }
    .btn-mini:hover { border-color: var(--sky); color: var(--sky-dark); }
    .btn-mini.danger:hover { border-color: var(--danger); color: var(--danger); background: var(--danger-soft); }
    .empty-state {
      text-align: center;
      padding: 46px 20px;
      color: var(--ink-muted);
    }
    @media (max-width: 820px) {
      .stats-row { grid-template-columns: repeat(2, 1fr); }
    }
  </style>
</head>
<body>
  <div class="workspace-shell">
    <!-- Waybar -->
    <header class="waybar no-print">
      <div class="waybar-group">
        <span class="wb-pill wb-brand">
          <span class="wb-dot" aria-hidden="true"></span>
          hypr::db-viewer
        </span>
        <span class="wb-pill wb-status-green"><?php echo esc($engine); ?></span>
      </div>

      <div class="waybar-group">
        <a href="index.php" class="wb-pill" style="background:#FFFFFF;">+ New Application</a>
        <span class="wb-pill wb-clock" id="wb-clock">00:00:00</span>
      </div>
    </header>

    <!-- Header & Stats Tile -->
    <section class="tile tile-anim">
      <div class="tile-bar">
        <div class="tile-bar-left">
          <span class="window-dots" aria-hidden="true">
            <span class="dot-sun"></span><span class="dot-grass"></span><span class="dot-sky"></span>
          </span>
          <span class="tile-title">workspace://database-dashboard</span>
        </div>
        <span class="tile-badge badge-grass">Live Records</span>
      </div>
      <div class="tile-body">
        <div class="toolbar-row" style="margin-bottom:4px;">
          <div>
            <h1 class="hero-title" style="font-size:clamp(1.5rem,2.5vw,2rem);">
              Submitted <span class="serif-em" style="color:var(--sky);">Applications</span>
            </h1>
            <p style="font-size:0.88rem; color:var(--ink-secondary); margin-top:4px;">
              All form entries stored by the PHP backend. Search live, export CSV, or remove test entries.
            </p>
          </div>
          <div style="display:flex; gap:10px; flex-wrap:wrap;" class="no-print">
            <?php if ($total > 0): ?>
              <a href="submissions.php?export=csv" class="btn btn-secondary">Export CSV</a>
            <?php endif; ?>
            <a href="index.php" class="btn btn-primary">+ New Registration</a>
          </div>
        </div>

        <div class="stats-row">
          <div class="stat-card">
            <small>Total Submissions</small>
            <strong><?php echo $total; ?></strong>
          </div>
          <div class="stat-card">
            <small>Web Dev Track</small>
            <strong style="color:var(--sky);"><?php echo $trackCounts['Full-Stack Web Development']; ?></strong>
          </div>
          <div class="stat-card">
            <small>Systems Track</small>
            <strong style="color:var(--grass);"><?php echo $trackCounts['Systems Programming']; ?></strong>
          </div>
          <div class="stat-card">
            <small>AI &amp; ML Track</small>
            <strong style="color:var(--sun);"><?php echo $trackCounts['AI & Applied ML']; ?></strong>
          </div>
        </div>
      </div>
    </section>

    <!-- Records Table Tile -->
    <section class="tile tile-anim">
      <div class="tile-bar">
        <div class="tile-bar-left">
          <span class="window-dots" aria-hidden="true">
            <span class="dot-sun"></span><span class="dot-grass"></span><span class="dot-sky"></span>
          </span>
          <span class="tile-title">table://registrations</span>
        </div>
        <span class="tile-badge badge-sky"><?php echo $total; ?> row<?php echo $total === 1 ? '' : 's'; ?></span>
      </div>
      <div class="tile-body">
        <?php if (isset($_GET['deleted'])): ?>
          <div class="wb-pill wb-status-green" style="margin-bottom:14px;">Record deleted from database.</div>
        <?php endif; ?>

        <?php if (empty($records)): ?>
          <div class="empty-state">
            <p style="font-size:1.05rem; font-weight:600; color:var(--ink-primary);">No submissions yet</p>
            <p style="margin:6px 0 18px; font-size:0.88rem;">Submit the registration form once to see the live SQLite database record appear here.</p>
            <a href="index.php" class="btn btn-primary">Open Registration Form</a>
          </div>
        <?php else: ?>
          <div class="toolbar-row no-print">
            <input type="text" id="db-search" class="search-input" placeholder="Search by name, USN, email, ref ID, or track..." />
            <span class="wb-pill" id="visible-count"><?php echo $total; ?> shown</span>
          </div>

          <div class="db-table-wrap">
            <table class="db-table" id="db-table">
              <thead>
                <tr>
                  <th>Ref ID &amp; Time</th>
                  <th>Student</th>
                  <th>Academic</th>
                  <th>Track &amp; Skills</th>
                  <th>City / SOP</th>
                  <th class="no-print">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($records as $row):
                  $skillsVal = is_array($row['skills'] ?? null) ? implode(', ', $row['skills']) : (string)($row['skills'] ?? '');
                ?>
                  <tr>
                    <td>
                      <strong style="font-family:var(--font-mono); color:var(--sky-dark); font-size:0.78rem;"><?php echo esc($row['ref_id'] ?? ''); ?></strong>
                      <div style="font-family:var(--font-mono); font-size:0.7rem; color:var(--ink-muted); margin-top:3px;"><?php echo esc($row['submitted_at'] ?? ''); ?></div>
                    </td>
                    <td>
                      <strong style="color:var(--ink-primary);"><?php echo esc($row['full_name'] ?? ''); ?></strong>
                      <div style="font-size:0.78rem;"><?php echo esc($row['email'] ?? ''); ?></div>
                      <div style="font-family:var(--font-mono); font-size:0.74rem; color:var(--ink-muted);"><?php echo esc($row['phone'] ?? ''); ?> · <?php echo esc($row['gender'] ?? ''); ?></div>
                    </td>
                    <td>
                      <strong style="font-family:var(--font-mono); font-size:0.8rem; color:var(--ink-primary);"><?php echo esc($row['usn'] ?? ''); ?></strong>
                      <div style="font-size:0.78rem;"><?php echo esc($row['semester'] ?? ''); ?> · CGPA <strong><?php echo esc($row['cgpa'] ?? ''); ?></strong></div>
                      <div style="font-size:0.74rem; color:var(--ink-muted);"><?php echo esc($row['college'] ?? ''); ?></div>
                    </td>
                    <td>
                      <span class="skill-pill" style="background:var(--sky-soft); border-color:#BBD9F2; color:var(--sky-dark);"><?php echo esc($row['track'] ?? ''); ?></span>
                      <div style="font-size:0.74rem; margin-top:4px; color:var(--ink-muted);">Mode: <?php echo esc($row['mode'] ?? ''); ?></div>
                      <?php if ($skillsVal !== ''): ?>
                        <div style="font-size:0.72rem; margin-top:3px;"><?php echo esc($skillsVal); ?></div>
                      <?php endif; ?>
                    </td>
                    <td style="max-width:220px;">
                      <div style="font-size:0.78rem; font-weight:600; color:var(--ink-primary);"><?php echo esc($row['city'] ?? ''); ?></div>
                      <div style="font-size:0.74rem; margin-top:3px;"><?php echo esc($row['sop'] ?? ''); ?></div>
                    </td>
                    <td class="no-print">
                      <form method="POST" action="submissions.php" onsubmit="return confirm('Delete this record permanently?');">
                        <input type="hidden" name="delete_ref" value="<?php echo esc($row['ref_id'] ?? ''); ?>" />
                        <button type="submit" class="btn-mini danger">Delete</button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </section>
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" crossorigin="anonymous"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.2/anime.min.js" crossorigin="anonymous"></script>
  <script src="js/main.js"></script>
  <script>
    $(function () {
      $('#db-search').on('input', function () {
        const q = $(this).val().toLowerCase().trim();
        let visible = 0;
        $('#db-table tbody tr').each(function () {
          const match = $(this).text().toLowerCase().indexOf(q) !== -1;
          $(this).toggle(match);
          if (match) visible++;
        });
        $('#visible-count').text(visible + ' shown');
      });
    });
  </script>
</body>
</html>
