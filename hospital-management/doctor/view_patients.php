<?php
require '../config/config.php';
require '../includes/auth_check.php';
require '../includes/header.php';
if ($_SESSION['role'] !== 'doctor') die("Unauthorized");

// Show all patients who have appointments with this doctor (using JOIN and DISTINCT)
$doctor_id = $conn->query("SELECT doctor_id FROM doctor WHERE user_id={$_SESSION['user_id']}")->fetch_assoc()['doctor_id'];
$sql = "SELECT DISTINCT u.username, u.email, p.patient_id, p.dob, p.gender, p.contact_number, p.address
        FROM appointments a
        JOIN patient p ON a.patient_id = p.patient_id
        JOIN users u ON p.user_id = u.user_id
        WHERE a.doctor_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$res = $stmt->get_result();

echo "<h2>My Patients</h2><table>
<tr><th>Username</th><th>Email</th><th>DOB</th><th>Gender</th>
<th>Contact</th><th>Address</th></tr>";
while ($row = $res->fetch_assoc()) {
    echo "<tr>
      <td>{$row['username']}</td>
      <td>{$row['email']}</td>
      <td>{$row['dob']}</td>
      <td>{$row['gender']}</td>
      <td>{$row['contact_number']}</td>
      <td>{$row['address']}</td>
    </tr>";
}
echo "</table>";
require '../includes/footer.php';
?>
