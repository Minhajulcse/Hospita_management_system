<!DOCTYPE html><html><head>
<link rel="stylesheet" href="/hospital-management/css/style.css">
<title>Hospital Management System</title></head><body>
<div class="header">Hospital Management System</div>
<div class="menu">
  <a href="/hospital-management/public/index.php">Home</a>
  <?php if (isset($_SESSION['role'])): ?>
    <a href="/hospital-management/public/logout.php">Logout</a>
    <a href="/hospital-management/public/change_password.php">Change Password</a>
  <?php else: ?>
    <a href="/hospital-management/public/login.php">Login</a>
  <?php endif; ?>
</div>
