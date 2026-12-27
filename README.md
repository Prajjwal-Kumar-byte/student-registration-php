# Assignment 2 — Online Application / Registration Form (PHP)

A light-themed, warm summer **Hyprland-inspired** web application built with **HTML5, CSS3, JavaScript, jQuery, Anime.js, and PHP**.

## Folder Structure
```text
assignment2_app/
├── index.php        # Tiled registration form (Waybar, magnetic icons, dock, live validation)
├── submit.php       # PHP backend processor + formatted printable confirmation slip
├── css/
│   └── style.css    # Warm summer daylight Hyprland CSS + print stylesheet
├── js/
│   └── main.js      # jQuery validation, progress bar, Anime.js & cursor-reactive physics
├── data/            # Auto-saves submissions to submissions.json (if writable)
├── Dockerfile       # Ready for 1-click free PHP deployment on Render.com
├── DESIGN.md        # Summer Hyprland color, type, and motion tokens
└── README.md        # This guide
```

## Architecture (Frontend → Backend → Storage)
- **Frontend:** `index.php` (HTML5, CSS3, jQuery `3.7.1`, Anime.js `3.2.2`, cursor-reactive magnetic icons)
- **Backend:** `submit.php` (PHP `8.2` — validates, sanitizes via `htmlspecialchars()`, generates unique `REG-2026-XXXXXX` ref ID + IST timestamp, renders formatted receipt)
- **Storage:** Lightweight JSON log (`data/submissions.json`) — **no MySQL setup needed** to run or demo!

## 1. How to Run Locally

### Option A: PHP Built-in Server (Fastest — recommended)
Open a terminal inside `assignment2_app/` and run:
```bash
php -S localhost:8000
```
Then open **`http://localhost:8000`** in your browser. Click **Fill Sample Data (Demo)** → **Submit Application** to test!

### Option B: XAMPP (Windows)
1. Copy the `assignment2_app` folder into `C:\xampp\htdocs\`.
2. Start **Apache** in the XAMPP Control Panel.
3. Open **`http://localhost/assignment2_app/`** in your browser.

*(Note: Never double-click `index.php` directly — PHP files must be served through a PHP server like `php -S`, XAMPP, or Apache.)*

## 2. How to Deploy Free to the Cloud (PHP-Compatible)
Netlify Drop / GitHub Pages **do not run PHP**. Use either of these free hosts instead:

### Option A: Render.com using the included `Dockerfile` *(Recommended — clean HTTPS URL)*
1. Create a free public GitHub repo (e.g., `student-registration-php`) and upload everything inside `assignment2_app/` (including `Dockerfile`, `index.php`, `submit.php`, `css/`, `js/`).
2. Sign in at [render.com](https://render.com) → **New +** → **Web Service**.
3. Connect your GitHub repo.
4. Select **Environment: Docker** (Render detects `Dockerfile` automatically) and **Instance Type: Free**.
5. Click **Create Web Service**. After ~2 minutes, you get a live public `https://....onrender.com` URL that works on phones and laptops!

### Option B: InfinityFree *(Classic free PHP hosting, no Git needed)*
1. Create a free account at [infinityfree.com](https://www.infinityfree.com).
2. Open the **File Manager** → go to the `htdocs/` folder.
3. Upload all files inside `assignment2_app/` directly into `htdocs/`.
4. Open your free subdomain URL to view and test live!
