<?php
require '../config/config.php';
require '../includes/auth_check.php';
require '../includes/header.php';
if ($_SESSION['role'] !== 'admin') die("Unauthorized");

// Change appointment status
if (isset($_POST['appointment_id']) && isset($_POST['status'])) {
    $aid = intval($_POST['appointment_id']);
    $status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE appointments SET status=? WHERE appointment_id=?");
    $stmt->bind_param("si", $status, $aid);
    $stmt->execute();
    echo "<p>Appointment status updated.</p>";
}
// List appointments
$sql = "SELECT a.appointment_id, u1.username AS patient, u2.username AS doctor, a.appointment_date, a.appointment_time, a.status
    FROM appointments a
    JOIN patient p ON a.patient_id = p.patient_id
    JOIN users u1 ON p.user_id = u1.user_id
    JOIN doctor d ON a.doctor_id = d.doctor_id
    JOIN users u2 ON d.user_id = u2.user_id
    ORDER BY a.appointment_date DESC,a.appointment_time DESC";
$res = $conn->query($sql);
echo "<h2>Manage Appointments</h2><table>
<tr>
<th>ID</th>
<th>Patient</th>
<th>Doctor</th>
<th>Date</th>
<th>Time</th>
<th>Status</th>
<th>Change Status</th>
</tr>";
while ($row = $res->fetch_assoc()) {
    echo "<tr>
    <td>{$row['appointment_id']}</td>
    <td>{$row['patient']}</td>
    <td>{$row['doctor']}</td>
    <td>{$row['appointment_date']}</td>
    <td>{$row['appointment_time']}</td>
    <td>{$row['status']}</td>
    <td>
      <form method='post' style='display:inline'>
        <input type='hidden' name='appointment_id' value='{$row['appointment_id']}'>
        <select name='status'>
            <option value='scheduled'>scheduled</option>
            <option value='completed'>completed</option>
            <option value='cancelled'>cancelled</option>
        </select>
        <button type='submit'>Update</button>
      </form>
    </td>
    </tr>";
}
echo "</table>";
require '../includes/footer.php';
?>
