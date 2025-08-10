<?php
require '../config/config.php';
require '../includes/auth_check.php';
require '../includes/header.php';
if ($_SESSION['role'] !== 'doctor') die("Unauthorized");
?>
<h2>Doctor Dashboard</h2>
<ul>
  <li><a href="view_appointments.php">View My Appointments</a></li>
  <li><a href="add_medical_history.php">Add Medical History</a></li>
  <li><a href="view_patients.php">View Patients</a></li>
</ul>
<?php require '../includes/footer.php'; ?>
