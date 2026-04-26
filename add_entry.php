<?php
// add_entry.php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$userName = htmlspecialchars($_SESSION['user_name']);
$initials = strtoupper(substr($userName, 0, 1)) . (strpos($userName, ' ') !== false ? strtoupper(substr(strrchr($userName, ' '), 1, 1)) : '');

// Pre-select category if passed in URL (from dashboard "View all" link)
$precat = htmlspecialchars($_GET['cat'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Entry / All Entries — LifeLocker</title>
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
    <a href="dashboard.php" class="nav-link">Dashboard</a>
    <a href="add_entry.php" class="nav-link active">Add Entry</a>
    <a href="contact.php" class="nav-link">Contact</a>
    <a href="about.php" class="nav-link">About</a>
  </div>
  <div class="nav-user">
    <div class="avatar-sm"><?php echo $initials; ?></div>
    <a href="php/logout.php" class="nav-link" style="color:#dc2626;">Logout</a>
  </div>
</nav>

<div class="page-wrapper" style="display:grid;grid-template-columns:1fr 1fr;gap:32px;align-items:start;">

  <!-- Add Entry Form -->
  <div>
    <div class="page-header">
      <h1>Add entry</h1>
      <p>Store a new item in your vault.</p>
    </div>
    <div class="card">
      <div id="alertAddOk" class="alert alert-success"></div>
      <div id="alertAddErr" class="alert alert-danger"></div>
      <form id="addEntryForm" enctype="multipart/form-data">
        <div class="form-group">
          <label class="form-label">Title *</label>
          <input type="text" name="title" class="form-control" placeholder="e.g. Aadhar Card, SBI Statement…" required>
        </div>
        <div class="form-group">
          <label class="form-label">Category *</label>
          <select name="category" class="form-control" required>
            <option value="">Select a category</option>
            <option value="Documents" <?php echo ($precat==='Documents')?'selected':''; ?>>📄 Documents</option>
            <option value="Finance"   <?php echo ($precat==='Finance')  ?'selected':''; ?>>💰 Finance</option>
            <option value="Notes"     <?php echo ($precat==='Notes')    ?'selected':''; ?>>📝 Notes</option>
            <option value="Contacts"  <?php echo ($precat==='Contacts') ?'selected':''; ?>>👤 Contacts</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control" placeholder="Add details about this entry…"></textarea>
        </div>
        <div class="form-group">
          <label class="form-label">Tags <span style="font-weight:400;color:#9ca3af;">(comma-separated)</span></label>
          <input type="text" name="tags" class="form-control" placeholder="e.g. important, college, 2026">
        </div>
        <div class="form-group">
          <label class="form-label">File attachment <span style="font-weight:400;color:#9ca3af;">(optional, max 5 MB)</span></label>
          <input type="file" name="file" id="fileInput" accept=".pdf,image/*" style="display:none;">
          <div class="upload-zone" id="uploadZone">
            <div class="upload-icon">📁</div>
            <p id="uploadLabel">Click to upload PDF or image</p>
          </div>
        </div>
        <div style="display:flex;gap:10px;">
          <button type="submit" class="btn btn-primary">Save entry</button>
          <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
        </div>
      </form>
    </div>
  </div>

  <!-- All Entries panel -->
  <div>
    <div class="page-header">
      <h1>All entries</h1>
      <p>Filter and search your vault.</p>
    </div>

    <div class="filter-bar">
      <button class="filter-btn active" data-cat="All">All</button>
      <button class="filter-btn" data-cat="Documents">📄 Docs</button>
      <button class="filter-btn" data-cat="Finance">💰 Finance</button>
      <button class="filter-btn" data-cat="Notes">📝 Notes</button>
      <button class="filter-btn" data-cat="Contacts">👤 Contacts</button>
    </div>
    <div class="search-input-wrap" style="margin-bottom:14px;width:100%;">
      <svg width="14" height="14" fill="none" viewBox="0 0 14 14"><circle cx="6" cy="6" r="4" stroke="#9ca3af" stroke-width="1.3"/><line x1="9" y1="9" x2="12" y2="12" stroke="#9ca3af" stroke-width="1.3"/></svg>
      <input type="text" id="searchInput" placeholder="Search by title, tag, or description…">
    </div>

    <div class="entry-list" id="allEntries">
      <div style="padding:24px;color:#9ca3af;font-size:14px;">Loading…</div>
    </div>
  </div>

</div>

<script src="js/script.js"></script>
</body>
</html>
