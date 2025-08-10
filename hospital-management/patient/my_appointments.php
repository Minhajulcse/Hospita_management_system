<?php
require '../config/config.php';
require '../includes/auth_check.php';
require '../includes/header.php';
if ($_SESSION['role'] !== 'patient') die("Unauthorized");

$patient_id = $conn->query("SELECT patient_id FROM patient WHERE user_id={$_SESSION['user_id']}")->fetch_assoc()['patient_id'];

$sql = "SELECT a.appointment_id, u.username AS doctor_name, s.name AS specialization,
               a.appointment_date, a.appointment_time, a.status
        FROM appointments a
        JOIN doctor d ON a.doctor_id = d.doctor_id
        JOIN users u ON d.user_id = u.user_id
        JOIN doctor_specializations s ON d.spec_id = s.spec_id
        WHERE a.patient_id = ?
        ORDER BY a.appointment_date DESC, a.appointment_time DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$res = $stmt->get_result();

echo "<h2>My Appointments</h2><table>
<tr><th>ID</th><th>Doctor</th><th>Specialization</th><th>Date</th><th>Time</th><th>Status</th></tr>";
while ($row = $res->fetch_assoc()) {
    echo "<tr>
      <td>{$row['appointment_id']}</td>
      <td>{$row['doctor_name']}</td>
      <td>{$row['specialization']}</td>
      <td>{$row['appointment_date']}</td>
      <td>{$row['appointment_time']}</td>
      <td>{$row['status']}</td>
    </tr>";
}
echo "</table>";

require '../includes/footer.php';
?>
