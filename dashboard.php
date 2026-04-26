<?php
// dashboard.php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$userName = htmlspecialchars($_SESSION['user_name']);
$initials = strtoupper(substr($userName, 0, 1)) . (strpos($userName, ' ') !== false ? strtoupper(substr(strrchr($userName, ' '), 1, 1)) : '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard — LifeLocker</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
  <a href="index.php" class="navbar-brand">
    <div class="lock-icon">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
      </svg>
    </div>
    LifeLocker
  </a>
  <div class="nav-links">
    <a href="dashboard.php" class="nav-link active">Dashboard</a>
    <a href="add_entry.php" class="nav-link">Add Entry</a>
    <a href="contact.php" class="nav-link">Contact</a>
    <a href="about.php" class="nav-link">About</a>
  </div>
  <div class="nav-user">
    <div class="avatar-sm"><?php echo $initials; ?></div>
    <span style="display:none;display:block;" class="nav-link" style="display:none;"><?php echo $userName; ?></span>
    <a href="php/logout.php" class="nav-link" style="color:#dc2626;">Logout</a>
  </div>
</nav>

<div class="page-wrapper">
  <div class="page-header">
    <h1>Welcome back, <?php echo $userName; ?> 👋</h1>
    <p>Here's an overview of your personal vault.</p>
  </div>

  <!-- Stats -->
  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-label">Total entries</div>
      <div class="stat-val" id="statTotal">—</div>
    </div>
    <div class="stat-card doc">
      <div class="stat-label">Documents</div>
      <div class="stat-val" id="statDocs" style="color:#2563eb;">—</div>
    </div>
    <div class="stat-card fin">
      <div class="stat-label">Finance</div>
      <div class="stat-val" id="statFin" style="color:#0F6E56;">—</div>
    </div>
    <div class="stat-card note">
      <div class="stat-label">Notes</div>
      <div class="stat-val" id="statNotes" style="color:#d97706;">—</div>
    </div>
    <div class="stat-card con">
      <div class="stat-label">Contacts</div>
      <div class="stat-val" id="statCons" style="color:#db2777;">—</div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Unique tags</div>
      <div class="stat-val" id="statTags">—</div>
    </div>
  </div>

  <!-- Top bar -->
  <div class="section-header">
    <span class="section-title">Recent entries</span>
    <div style="display:flex;gap:10px;align-items:center;">
      <div class="search-input-wrap">
        <svg width="14" height="14" fill="none" viewBox="0 0 14 14"><circle cx="6" cy="6" r="4" stroke="#9ca3af" stroke-width="1.3"/><line x1="9" y1="9" x2="12" y2="12" stroke="#9ca3af" stroke-width="1.3"/></svg>
        <input type="text" id="dashSearch" placeholder="Search entries…">
      </div>
      <a href="add_entry.php" class="btn btn-primary btn-sm">+ New entry</a>
      <a href="add_entry.php?cat=entries" class="btn btn-secondary btn-sm">View all</a>
    </div>
  </div>

  <!-- Entries list -->
  <div class="entry-list" id="dashEntries">
    <div style="padding:24px;color:#9ca3af;font-size:14px;">Loading…</div>
  </div>
</div>

<script src="js/script.js"></script>
</body>
</html>
