<?php
require '../config/config.php';
require '../includes/auth_check.php';
require '../includes/header.php';
if ($_SESSION['role'] !== 'admin') die("Unauthorized");
?>
<h2>Admin Dashboard</h2>
<ul>
  <li><a href="manage_doctors.php">Manage Doctors</a></li>
  <li><a href="manage_patients.php">Manage Patients</a></li>
  <li><a href="manage_appointments.php">Manage Appointments</a></li>
  <li><a href="manage_specializations.php">Manage Specializations</a></li>
</ul>
<?php require '../includes/footer.php'; ?>
