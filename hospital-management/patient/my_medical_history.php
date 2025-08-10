<?php
require '../config/config.php';
require '../includes/auth_check.php';
require '../includes/header.php';
if ($_SESSION['role'] !== 'patient') die("Unauthorized");

$patient_id = $conn->query("SELECT patient_id FROM patient WHERE user_id={$_SESSION['user_id']}")->fetch_assoc()['patient_id'];

$sql = "SELECT h.history_id, u.username AS doctor_name, h.diagnosis, h.treatment, h.record_date
        FROM medical_history h
        JOIN doctor d ON h.doctor_id = d.doctor_id
        JOIN users u ON d.user_id = u.user_id
        WHERE h.patient_id = ?
        ORDER BY h.record_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$res = $stmt->get_result();

echo "<h2>My Medical History</h2><table>
<tr><th>ID</th><th>Doctor</th><th>Diagnosis</th><th>Treatment</th><th>Date</th></tr>";
while ($row = $res->fetch_assoc()) {
    echo "<tr>
      <td>{$row['history_id']}</td>
      <td>{$row['doctor_name']}</td>
      <td>{$row['diagnosis']}</td>
      <td>{$row['treatment']}</td>
      <td>{$row['record_date']}</td>
    </tr>";
}
echo "</table>";

require '../includes/footer.php';
?>
