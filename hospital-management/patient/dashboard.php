<?php
require '../config/config.php';
require '../includes/auth_check.php';
require '../includes/header.php';
if ($_SESSION['role'] !== 'patient') die("Unauthorized");
?>
<h2>Patient Dashboard</h2>
<ul>
  <li><a href="book_appointment.php">Book Appointment</a></li>
  <li><a href="my_appointments.php">My Appointments</a></li>
  <li><a href="my_medical_history.php">My Medical History</a></li>
  <li><a href="contact_us.php">Contact Us</a></li>
</ul>
<?php require '../includes/footer.php'; ?>
