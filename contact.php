<?php
// contact.php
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
  <title>Contact — LifeLocker</title>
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
    <a href="contact.php" class="nav-link active">Contact</a>
    <a href="about.php" class="nav-link">About</a>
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

<div class="page-wrapper" style="max-width:560px;">
  <div class="page-header">
    <h1>Contact</h1>
    <p>Questions or feedback? Reach out below.</p>
  </div>

  <div class="card">
    <div id="contactOk" class="alert alert-success">Message sent! Thank you for reaching out.</div>
    <div id="contactErr" class="alert alert-danger"></div>

    <form id="contactForm">
      <div class="form-group">
        <label class="form-label">Your name</label>
        <input type="text" name="name" class="form-control" placeholder="Full name" value="<?php echo $userName; ?>" required>
      </div>
      <div class="form-group">
        <label class="form-label">Email address</label>
        <input type="email" name="email" class="form-control" placeholder="you@email.com" required>
      </div>
      <div class="form-group">
        <label class="form-label">Subject</label>
        <select name="subject" class="form-control">
          <option>General enquiry</option>
          <option>Bug report</option>
          <option>Feature request</option>
          <option>Other</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Message</label>
        <textarea name="message" class="form-control" rows="5" placeholder="Write your message here…" required></textarea>
      </div>
      <button type="submit" id="contactBtn" class="btn btn-primary">Send message</button>
    </form>
  </div>

  <div style="margin-top:20px;text-align:center;font-size:13px;color:#9ca3af;">
    Web Technologies (23CSE404) &mdash; Capstone Project
  </div>
</div>

<script src="js/script.js"></script>
<script>
document.getElementById('contactForm').addEventListener('submit', function(e) {
  e.preventDefault();
  var btn = document.getElementById('contactBtn');
  btn.disabled = true; btn.textContent = 'Sending…';
  // Simulated send (no backend for contact in this demo)
  setTimeout(function() {
    document.getElementById('contactOk').classList.add('show');
    document.getElementById('contactForm').reset();
    btn.disabled = false; btn.textContent = 'Send message';
  }, 900);
});
</script>
</body>
</html>
