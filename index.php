<?php
// index.php — Landing page
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>LifeLocker — Your Personal Data Vault</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<!-- Hero Section -->
<section class="hero">
  <div>
    <div style="display:flex;align-items:center;justify-content:center;gap:12px;margin-bottom:24px;">
      <div class="lock-icon" style="width:52px;height:52px;background:#fff;border-radius:14px;display:flex;align-items:center;justify-content:center;">
        <span style="font-size:26px;">🔐</span>
      </div>
      <span style="font-size:32px;font-weight:700;color:#fff;">LifeLocker</span>
    </div>
    <h1>Your personal data vault,<br><span>organized & secure</span></h1>
    <p>Store documents, finances, notes, and contacts in one structured place. Find anything instantly with tags and filters.</p>
    <div class="hero-btns">
      <a href="login.php" class="btn btn-hero-primary">Get started free</a>
      <a href="about.php" class="btn btn-hero-secondary">Learn more</a>
    </div>
  </div>
</section>

<!-- Features Section -->
<section class="features-section">
  <div class="section-center">
    <h2>Everything you need to organize your life</h2>
    <p>Four powerful categories keep all your personal data structured and easy to find.</p>
  </div>
  <div class="features-grid">
    <div class="feature-card">
      <div class="icon">📄</div>
      <h3>Documents</h3>
      <p>Store IDs, certificates, and important documents with file attachments.</p>
    </div>
    <div class="feature-card">
      <div class="icon">💰</div>
      <h3>Finance</h3>
      <p>Track bank statements, receipts, and financial records securely.</p>
    </div>
    <div class="feature-card">
      <div class="icon">📝</div>
      <h3>Notes</h3>
      <p>Capture important notes, ideas, and reminders all in one place.</p>
    </div>
    <div class="feature-card">
      <div class="icon">👤</div>
      <h3>Contacts</h3>
      <p>Save important contacts with details you can retrieve anytime.</p>
    </div>
    <div class="feature-card">
      <div class="icon">🏷️</div>
      <h3>Tags & Filters</h3>
      <p>Tag any entry and filter instantly. Find what you need in seconds.</p>
    </div>
    <div class="feature-card">
      <div class="icon">🔒</div>
      <h3>Secure Login</h3>
      <p>Password-protected accounts keep your data private and safe.</p>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section style="background:#0F6E56;padding:48px 20px;text-align:center;color:#fff;">
  <h2 style="font-size:26px;font-weight:700;margin-bottom:12px;">Start organizing your life today</h2>
  <p style="color:rgba(255,255,255,.8);margin-bottom:24px;">Free to use. No credit card required.</p>
  <a href="register.php" class="btn btn-hero-primary">Create your vault</a>
</section>

<!-- Footer -->
<footer style="background:#0d1b2a;color:rgba(255,255,255,.5);text-align:center;padding:20px;font-size:13px;">
  LifeLocker &copy; 2026 &mdash; Web Technologies (23CSE404) Capstone Project
</footer>

</body>
</html>
