<?php
// login.php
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
  <title>Login — LifeLocker</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<div class="auth-wrapper">
  <div class="auth-box">

    <div class="auth-brand">
      <div class="lock-icon">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
        </svg>
      </div>
      <span class="auth-title">LifeLocker</span>
    </div>
    <p class="auth-subtitle">Sign in to access your vault</p>

    <!-- Tabs -->
    <div class="auth-tabs">
      <button class="auth-tab active" id="tabLogin" onclick="switchAuthTab('login')">Login</button>
      <button class="auth-tab" id="tabReg" onclick="switchAuthTab('register')">Register</button>
    </div>

    <!-- Login Form -->
    <div id="loginForm">
      <div id="alertLogin" class="alert alert-danger"></div>
      <form onsubmit="handleLogin(event)">
        <div class="form-group">
          <label class="form-label">Email address</label>
          <input type="email" name="email" id="loginEmail" class="form-control" placeholder="you@email.com" required>
        </div>
        <div class="form-group">
          <label class="form-label">Password</label>
          <input type="password" name="password" id="loginPass" class="form-control" placeholder="••••••••" required>
        </div>
        <button type="submit" id="loginBtn" class="btn btn-primary btn-block">Sign in</button>
      </form>
      <p style="text-align:center;margin-top:12px;font-size:12px;color:#9ca3af;">Demo: demo@life.com / demo123</p>
    </div>

    <!-- Register Form -->
    <div id="regForm" style="display:none;">
      <div id="alertRegOk" class="alert alert-success"></div>
      <div id="alertReg" class="alert alert-danger"></div>
      <form onsubmit="handleRegister(event)">
        <div class="form-group">
          <label class="form-label">Full name</label>
          <input type="text" name="name" class="form-control" placeholder="Arjun Sharma" required>
        </div>
        <div class="form-group">
          <label class="form-label">Email address</label>
          <input type="email" name="email" class="form-control" placeholder="you@email.com" required>
        </div>
        <div class="form-group">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" placeholder="Min 6 characters" required minlength="6">
        </div>
        <button type="submit" id="regBtn" class="btn btn-primary btn-block">Create account</button>
      </form>
    </div>

    <div class="auth-footer">
      <a href="index.php">&larr; Back to home</a>
    </div>
  </div>
</div>

<script src="js/script.js"></script>
<script>
function handleLogin(e) {
  e.preventDefault();
  var btn = document.getElementById('loginBtn');
  btn.disabled = true; btn.textContent = 'Signing in…';

  var data = new FormData(e.target);
  fetch('php/login_process.php', { method: 'POST', body: data })
    .then(function(r){ return r.json(); })
    .then(function(res) {
      if (res.success) {
        window.location.href = 'dashboard.php';
      } else {
        var el = document.getElementById('alertLogin');
        el.textContent = res.message; el.classList.add('show');
        btn.disabled = false; btn.textContent = 'Sign in';
      }
    })
    .catch(function() {
      var el = document.getElementById('alertLogin');
      el.textContent = 'Network error. Please try again.'; el.classList.add('show');
      btn.disabled = false; btn.textContent = 'Sign in';
    });
}

function handleRegister(e) {
  e.preventDefault();
  var btn = document.getElementById('regBtn');
  btn.disabled = true; btn.textContent = 'Creating account…';

  var data = new FormData(e.target);
  fetch('php/register_process.php', { method: 'POST', body: data })
    .then(function(r){ return r.json(); })
    .then(function(res) {
      if (res.success) {
        var ok = document.getElementById('alertRegOk');
        ok.textContent = res.message; ok.classList.add('show');
        setTimeout(function(){ switchAuthTab('login'); }, 1800);
      } else {
        var el = document.getElementById('alertReg');
        el.textContent = res.message; el.classList.add('show');
      }
      btn.disabled = false; btn.textContent = 'Create account';
    })
    .catch(function() {
      var el = document.getElementById('alertReg');
      el.textContent = 'Network error.'; el.classList.add('show');
      btn.disabled = false; btn.textContent = 'Create account';
    });
}
</script>
</body>
</html>
