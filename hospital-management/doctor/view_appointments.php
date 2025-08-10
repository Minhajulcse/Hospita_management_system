<?php
require '../config/config.php';
require '../includes/auth_check.php';
require '../includes/header.php';
if ($_SESSION['role'] !== 'doctor') die("Unauthorized");

$doctor_id = $conn->query("SELECT doctor_id FROM doctor WHERE user_id={$_SESSION['user_id']}")->fetch_assoc()['doctor_id'];
$sql = "SELECT a.appointment_id, u.username AS patient_name, a.appointment_date, a.appointment_time, a.status
        FROM appointments a
        JOIN patient p ON a.patient_id = p.patient_id
        JOIN users u ON p.user_id = u.user_id
        WHERE a.doctor_id = ?
        ORDER BY a.appointment_date DESC, a.appointment_time DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$res = $stmt->get_result();

echo "<h2>My Appointments</h2><table>
<tr><th>ID</th><th>Patient</th><th>Date</th><th>Time</th><th>Status</th></tr>";
while ($row = $res->fetch_assoc()) {
    echo "<tr>
        <td>{$row['appointment_id']}</td>
        <td>{$row['patient_name']}</td>
        <td>{$row['appointment_date']}</td>
        <td>{$row['appointment_time']}</td>
        <td>{$row['status']}</td>
    </tr>";
}
echo "</table>";
require '../includes/footer.php';
?>
