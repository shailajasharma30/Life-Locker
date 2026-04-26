<?php
// about.php
session_start();
$loggedIn = isset($_SESSION['user_id']);
$userName = $loggedIn ? htmlspecialchars($_SESSION['user_name']) : '';
$initials = $loggedIn ? strtoupper(substr($userName,0,1)).(strpos($userName,' ')!==false?strtoupper(substr(strrchr($userName,' '),1,1)):'') : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About — LifeLocker</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>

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
    <?php if ($loggedIn): ?>
      <a href="dashboard.php" class="nav-link">Dashboard</a>
      <a href="add_entry.php" class="nav-link">Add Entry</a>
    <?php endif; ?>
    <a href="contact.php" class="nav-link">Contact</a>
    <a href="about.php" class="nav-link active">About</a>
  </div>
  <div class="nav-user">
    <?php if ($loggedIn): ?>
      <div class="avatar-sm"><?php echo $initials; ?></div>
      <a href="php/logout.php" class="nav-link" style="color:#dc2626;">Logout</a>
    <?php else: ?>
      <a href="login.php" class="btn btn-primary btn-sm">Login</a>
    <?php endif; ?>
  </div>
</nav>

<div class="page-wrapper" style="max-width:720px;">
  <div class="page-header">
    <h1>About LifeLocker</h1>
    <p>A Web Technologies (23CSE404) Capstone Project</p>
  </div>

  <div class="card" style="margin-bottom:20px;">
    <h2 style="font-size:17px;font-weight:600;margin-bottom:12px;">Project Overview</h2>
    <p style="color:#4b5563;line-height:1.7;">LifeLocker is a multi-page web application that allows users to securely store, organize, and retrieve important personal data in a structured manner. Unlike traditional file storage systems, LifeLocker focuses on categorization, tagging, and easy retrieval of information.</p>
  </div>

  <div class="card" style="margin-bottom:20px;">
    <h2 style="font-size:17px;font-weight:600;margin-bottom:16px;">Tech Stack</h2>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
      <div>
        <div style="font-size:12px;color:#9ca3af;margin-bottom:4px;text-transform:uppercase;letter-spacing:.04em;">Frontend</div>
        <div style="font-size:14px;color:#1a1a1a;">HTML5 &bull; CSS3 &bull; Vanilla JS</div>
      </div>
      <div>
        <div style="font-size:12px;color:#9ca3af;margin-bottom:4px;text-transform:uppercase;letter-spacing:.04em;">Backend</div>
        <div style="font-size:14px;color:#1a1a1a;">PHP (Core PHP)</div>
      </div>
      <div>
        <div style="font-size:12px;color:#9ca3af;margin-bottom:4px;text-transform:uppercase;letter-spacing:.04em;">Database</div>
        <div style="font-size:14px;color:#1a1a1a;">MySQL via phpMyAdmin</div>
      </div>
      <div>
        <div style="font-size:12px;color:#9ca3af;margin-bottom:4px;text-transform:uppercase;letter-spacing:.04em;">Environment</div>
        <div style="font-size:14px;color:#1a1a1a;">XAMPP (Apache + MySQL)</div>
      </div>
    </div>
  </div>

  <div class="card" style="margin-bottom:20px;">
    <h2 style="font-size:17px;font-weight:600;margin-bottom:12px;">Evaluation Coverage</h2>
    <table style="width:100%;font-size:14px;border-collapse:collapse;">
      <?php
      $items = [
        ['Multi-page website', true],
        ['Responsive design', true],
        ['JavaScript functionality', true],
        ['PHP backend features', true],
        ['MySQL integration', true],
        ['GitHub + Deployment', true],
        ['File upload', true],
        ['Session management', true],
      ];
      foreach ($items as $item):
      ?>
      <tr style="border-bottom:1px solid #f3f4f6;">
        <td style="padding:8px 0;"><?php echo $item[0]; ?></td>
        <td style="text-align:right;padding:8px 0;">
          <?php if ($item[1]): ?>
            <span style="color:#0F6E56;font-weight:600;">✓ Done</span>
          <?php else: ?>
            <span style="color:#9ca3af;">Planned</span>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>
  </div>
</div>

</body>
</html>
