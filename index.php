<?php
session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
}
$csrfToken = $_SESSION['csrf_token'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Student Registration Portal — Assignment 2</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
  <div class="workspace-shell">
    <!-- Floating Waybar Top Bar -->
    <header class="waybar" aria-label="Workspace status bar">
      <div class="waybar-group">
        <span class="wb-pill wb-brand">
          <span class="wb-dot" aria-hidden="true"></span>
          hypr::reg-portal
        </span>
        <span class="wb-pill wb-status-green">PHP 8 + jQuery</span>
      </div>

      <nav class="wb-workspaces" aria-label="Form section workspaces">
        <button type="button" class="ws-btn active" data-scroll="#ws-personal">01 personal</button>
        <button type="button" class="ws-btn" data-scroll="#ws-academic">02 academic</button>
        <button type="button" class="ws-btn" data-scroll="#ws-track">03 track</button>
        <button type="button" class="ws-btn" data-scroll="#ws-address">04 submit</button>
      </nav>

      <div class="waybar-group">
        <a href="submissions.php" class="wb-pill" style="background:#FFFFFF; font-weight:600;">DB Viewer</a>
        <span class="wb-pill wb-clock" id="wb-clock">00:00:00</span>
      </div>
    </header>

    <!-- Hero Window Tile -->
    <section class="tile tile-anim">
      <div class="tile-bar">
        <div class="tile-bar-left">
          <span class="window-dots" aria-hidden="true">
            <span class="dot-sun"></span>
            <span class="dot-grass"></span>
            <span class="dot-sky"></span>
          </span>
          <span class="tile-title">workspace://00-welcome</span>
        </div>
        <span class="tile-badge badge-sky">Assignment 02 · Summer Light</span>
      </div>

      <div class="tile-body hero-tile-content">
        <div>
          <span class="hero-kicker">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
            Online Application &amp; Registration Form
          </span>
          <h1 class="hero-title">
            Apply smoothly, <span class="serif-em">print instantly</span> upon submission.
          </h1>
          <p class="hero-sub">
            Fill in your student registration details across these tiled workspace panes. jQuery validates your input in real time, and PHP formats your confirmed application receipt right in the browser.
          </p>
          <div class="hero-quick-actions">
            <button type="button" id="btn-fill-sample" class="btn btn-soft">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v3M12 18v3M3 12h3M18 12h3"/><circle cx="12" cy="12" r="4"/></svg>
              Fill Sample Data (Demo)
            </button>
            <span class="wb-pill" style="background:var(--sun-soft); border-color:#EDD099; color:#8A510E;">
              Move cursor over icons &amp; dock
            </span>
          </div>
        </div>

        <aside class="progress-panel" aria-live="polite">
          <div class="progress-header">
            <span class="progress-label">Form Completion</span>
            <span class="progress-pct" id="progress-pct">0%</span>
          </div>
          <div class="progress-track">
            <div class="progress-fill" id="progress-fill"></div>
          </div>
          <p class="progress-hint" id="progress-hint">0 of 14 required fields completed.</p>
        </aside>
      </div>
    </section>

    <!-- Registration Form (POST -> submit.php) -->
    <form id="registration-form" action="submit.php" method="POST" novalidate>
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>" />

      <div class="tiling-grid">
        <!-- Tile 01: Personal Information -->
        <section class="tile tile-anim" id="ws-personal">
          <div class="tile-bar">
            <div class="tile-bar-left">
              <span class="window-dots" aria-hidden="true">
                <span class="dot-sun"></span>
                <span class="dot-grass"></span>
                <span class="dot-sky"></span>
              </span>
              <span class="tile-title">tile://01-personal-info</span>
            </div>
            <span class="tile-badge badge-sky">Required</span>
          </div>
          <div class="tile-body">
            <div class="tile-heading-row">
              <div class="mag-icon sky" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M5 20a7 7 0 0 1 14 0"/></svg>
              </div>
              <div>
                <h2>Personal Information</h2>
                <p>Basic identity and contact details</p>
              </div>
            </div>

            <div class="fields-grid">
              <div class="field field-full">
                <label for="full_name">Full Name <span class="req">*</span></label>
                <input type="text" id="full_name" name="full_name" placeholder="e.g., Prajjwal Kumar" required />
                <span class="field-error">Please enter your full name.</span>
              </div>

              <div class="field">
                <label for="email">Email Address <span class="req">*</span></label>
                <input type="email" id="email" name="email" placeholder="you@example.com" required />
                <span class="field-error">Enter a valid email address.</span>
              </div>

              <div class="field">
                <label for="phone">Mobile Number <span class="req">*</span></label>
                <input type="tel" id="phone" name="phone" placeholder="10-digit mobile number" required />
                <span class="field-error">Enter a valid 10-digit phone number.</span>
              </div>

              <div class="field">
                <label for="dob">Date of Birth <span class="req">*</span></label>
                <input type="date" id="dob" name="dob" required />
                <span class="field-error">Select your date of birth.</span>
              </div>

              <div class="field">
                <label for="gender">Gender <span class="req">*</span></label>
                <select id="gender" name="gender" required>
                  <option value="">Select gender</option>
                  <option value="Male">Male</option>
                  <option value="Female">Female</option>
                  <option value="Non-binary">Non-binary</option>
                  <option value="Prefer not to say">Prefer not to say</option>
                </select>
                <span class="field-error">Please choose a gender option.</span>
              </div>

              <div class="field field-full">
                <label for="blood_group">Blood Group (Optional)</label>
                <select id="blood_group" name="blood_group">
                  <option value="">Not specified</option>
                  <option value="A+">A+</option>
                  <option value="A-">A-</option>
                  <option value="B+">B+</option>
                  <option value="B-">B-</option>
                  <option value="AB+">AB+</option>
                  <option value="AB-">AB-</option>
                  <option value="O+">O+</option>
                  <option value="O-">O-</option>
                </select>
              </div>
            </div>
          </div>
        </section>

        <!-- Tile 02: Academic Details -->
        <section class="tile tile-anim" id="ws-academic">
          <div class="tile-bar">
            <div class="tile-bar-left">
              <span class="window-dots" aria-hidden="true">
                <span class="dot-sun"></span>
                <span class="dot-grass"></span>
                <span class="dot-sky"></span>
              </span>
              <span class="tile-title">tile://02-academic-record</span>
            </div>
            <span class="tile-badge badge-grass">Verified</span>
          </div>
          <div class="tile-body">
            <div class="tile-heading-row">
              <div class="mag-icon grass" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
              </div>
              <div>
                <h2>Academic Details</h2>
                <p>Institution, enrollment, and standing</p>
              </div>
            </div>

            <div class="fields-grid">
              <div class="field">
                <label for="usn">USN / Roll Number <span class="req">*</span></label>
                <input type="text" id="usn" name="usn" placeholder="e.g., 1BI24CS150" required />
                <span class="field-error">Enter your USN or Roll Number.</span>
              </div>

              <div class="field">
                <label for="semester">Current Semester <span class="req">*</span></label>
                <select id="semester" name="semester" required>
                  <option value="">Select semester</option>
                  <option value="1st Semester">1st Semester</option>
                  <option value="2nd Semester">2nd Semester</option>
                  <option value="3rd Semester">3rd Semester</option>
                  <option value="4th Semester">4th Semester</option>
                  <option value="5th Semester">5th Semester</option>
                  <option value="6th Semester">6th Semester</option>
                  <option value="7th Semester">7th Semester</option>
                  <option value="8th Semester">8th Semester</option>
                </select>
                <span class="field-error">Select your current semester.</span>
              </div>

              <div class="field field-full">
                <label for="program">Program / Degree <span class="req">*</span></label>
                <input type="text" id="program" name="program" placeholder="e.g., B.E. Computer Science & Engineering" required />
                <span class="field-error">Enter your degree or program.</span>
              </div>

              <div class="field field-full">
                <label for="college">College / Institution <span class="req">*</span></label>
                <input type="text" id="college" name="college" placeholder="e.g., Bangalore Institute of Technology, Bengaluru" required />
                <span class="field-error">Enter your college name.</span>
              </div>

              <div class="field field-full">
                <label for="cgpa">Current CGPA (0 – 10) <span class="req">*</span></label>
                <input type="number" id="cgpa" name="cgpa" min="0" max="10" step="0.01" placeholder="e.g., 8.89" required />
                <span class="field-error">Enter a CGPA between 0 and 10.</span>
              </div>
            </div>
          </div>
        </section>

        <!-- Tile 03: Course Track & Skills (Full Width) -->
        <section class="tile tile-anim tile-span-2" id="ws-track">
          <div class="tile-bar">
            <div class="tile-bar-left">
              <span class="window-dots" aria-hidden="true">
                <span class="dot-sun"></span>
                <span class="dot-grass"></span>
                <span class="dot-sky"></span>
              </span>
              <span class="tile-title">tile://03-track-preferences</span>
            </div>
            <span class="tile-badge badge-sun">Interactive</span>
          </div>
          <div class="tile-body">
            <div class="tile-heading-row">
              <div class="mag-icon sun" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="14" rx="2"/><path d="M8 21h8M12 18v3"/><path d="m8 10 2 2-2 2M13 14h3"/></svg>
              </div>
              <div>
                <h2>Program Track &amp; Interests</h2>
                <p>Select your primary workshop track, attendance mode, and technical skills</p>
              </div>
            </div>

            <div class="fields-grid">
              <div class="field field-full">
                <label>Primary Track <span class="req">*</span></label>
                <div class="choice-grid">
                  <label class="choice-card selected">
                    <input type="radio" name="track" value="Full-Stack Web Development" checked />
                    <strong>Full-Stack Web Dev</strong>
                    <span>HTML, CSS, JS, jQuery, PHP &amp; APIs</span>
                  </label>
                  <label class="choice-card">
                    <input type="radio" name="track" value="Systems Programming" />
                    <strong>Systems Programming</strong>
                    <span>C, C++, Rust, Linux &amp; Networking</span>
                  </label>
                  <label class="choice-card">
                    <input type="radio" name="track" value="AI & Applied ML" />
                    <strong>AI &amp; Applied ML</strong>
                    <span>Python, PyTorch, RAG &amp; Evaluation</span>
                  </label>
                </div>
              </div>

              <div class="field field-full">
                <label>Attendance Mode</label>
                <div class="choice-grid">
                  <label class="choice-card grass-sel selected">
                    <input type="radio" name="mode" value="Hybrid" checked />
                    <strong>Hybrid</strong>
                    <span>In-person labs + online sessions</span>
                  </label>
                  <label class="choice-card grass-sel">
                    <input type="radio" name="mode" value="On-Campus" />
                    <strong>On-Campus</strong>
                    <span>Attend directly in the lab</span>
                  </label>
                  <label class="choice-card grass-sel">
                    <input type="radio" name="mode" value="Online" />
                    <strong>Online</strong>
                    <span>Live remote participation</span>
                  </label>
                </div>
              </div>

              <div class="field field-full">
                <label>Technical Skills (Select all that apply)</label>
                <div class="chip-row">
                  <label class="chip-check"><input type="checkbox" name="skills[]" value="HTML/CSS/JS" /> HTML / CSS / JS</label>
                  <label class="chip-check"><input type="checkbox" name="skills[]" value="PHP & MySQL" /> PHP &amp; MySQL</label>
                  <label class="chip-check"><input type="checkbox" name="skills[]" value="C / Rust Systems" /> C / Rust Systems</label>
                  <label class="chip-check"><input type="checkbox" name="skills[]" value="Python & ML" /> Python &amp; ML</label>
                  <label class="chip-check"><input type="checkbox" name="skills[]" value="AI / RAG" /> AI / RAG</label>
                  <label class="chip-check"><input type="checkbox" name="skills[]" value="Git & Linux" /> Git &amp; Linux</label>
                  <label class="chip-check"><input type="checkbox" name="skills[]" value="Competitive Programming" /> Competitive Prog.</label>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- Tile 04: Address, SOP & Submit (Full Width) -->
        <section class="tile tile-anim tile-span-2" id="ws-address">
          <div class="tile-bar">
            <div class="tile-bar-left">
              <span class="window-dots" aria-hidden="true">
                <span class="dot-sun"></span>
                <span class="dot-grass"></span>
                <span class="dot-sky"></span>
              </span>
              <span class="tile-title">tile://04-address-and-submit</span>
            </div>
            <span class="tile-badge badge-grass">Final Step</span>
          </div>
          <div class="tile-body">
            <div class="tile-heading-row">
              <div class="mag-icon sky" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 1 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
              </div>
              <div>
                <h2>Address &amp; Statement</h2>
                <p>Mailing details and brief motivation note</p>
              </div>
            </div>

            <div class="fields-grid">
              <div class="field">
                <label for="city">City &amp; State <span class="req">*</span></label>
                <input type="text" id="city" name="city" placeholder="e.g., Bengaluru, Karnataka" required />
                <span class="field-error">Enter your city and state.</span>
              </div>

              <div class="field">
                <label for="address">Permanent Address <span class="req">*</span></label>
                <input type="text" id="address" name="address" placeholder="Street, Area, Pincode" required />
                <span class="field-error">Enter your permanent address.</span>
              </div>

              <div class="field field-full">
                <label for="sop">Short Statement of Purpose <span class="req">*</span></label>
                <textarea id="sop" name="sop" placeholder="Tell us briefly what you want to learn or build in this program..." required></textarea>
                <span class="field-error">Please write a brief statement of purpose.</span>
              </div>

              <div class="field field-full">
                <label class="consent-box" for="agree_terms">
                  <input type="checkbox" id="agree_terms" name="agree_terms" value="Yes" required />
                  <span>I confirm that the information entered in this application form is accurate and ready to be displayed on my registration confirmation sheet.</span>
                </label>
              </div>
            </div>

            <div class="submit-bar" style="margin-top:20px;">
              <button type="reset" id="btn-reset-form" class="btn btn-secondary">
                Clear Form
              </button>
              <button type="submit" id="btn-submit-form" class="btn btn-primary">
                Submit Application
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
              </button>
            </div>
          </div>
        </section>
      </div>
    </form>
  </div>

  <!-- Floating Cursor-Reactive Hyprland Dock -->
  <nav class="hypr-dock no-print" aria-label="Quick workspace dock">
    <a href="#ws-personal" class="dock-item" aria-label="Personal Info">
      <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M5 20a7 7 0 0 1 14 0"/></svg>
      <span class="dock-tooltip">01 Personal</span>
    </a>
    <a href="#ws-academic" class="dock-item grass" aria-label="Academic Info">
      <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
      <span class="dock-tooltip">02 Academic</span>
    </a>
    <a href="#ws-track" class="dock-item sun" aria-label="Track & Skills">
      <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="14" rx="2"/><path d="m8 10 2 2-2 2M13 14h3"/></svg>
      <span class="dock-tooltip">03 Track</span>
    </a>
    <a href="#ws-address" class="dock-item" aria-label="Address & Submit">
      <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 1 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
      <span class="dock-tooltip">04 Submit</span>
    </a>
    <span class="dock-divider" aria-hidden="true"></span>
    <button type="button" class="dock-item grass" onclick="window.scrollTo({top:0,behavior:'smooth'})" aria-label="Scroll to top">
      <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m18 15-6-6-6 6"/></svg>
      <span class="dock-tooltip">Top</span>
    </button>
  </nav>

  <div id="toast" class="toast" role="status" aria-live="polite"></div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" crossorigin="anonymous"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.2/anime.min.js" crossorigin="anonymous"></script>
  <script src="js/main.js"></script>
</body>
</html>
