<?php
require '../config/config.php';
require '../includes/auth_check.php';
require '../includes/header.php';
if ($_SESSION['role'] !== 'admin') die("Unauthorized");

// Delete patient
if (isset($_GET['delete'])) {
    $patient_id = intval($_GET['delete']);
    $conn->query("DELETE FROM patient WHERE patient_id=$patient_id");
    echo "<p>Patient deleted.</p>";
}

// List patients
$res = $conn->query("SELECT p.patient_id, u.username, u.email, p.dob, p.gender, p.contact_number, p.address
    FROM patient p
    JOIN users u ON p.user_id = u.user_id");

echo "<h2>Manage Patients</h2><table>
<tr>
<th>Username</th><th>Email</th>
<th>Date of Birth</th><th>Gender</th><th>Contact</th><th>Address</th><th>Action</th>
</tr>";
while ($row = $res->fetch_assoc()) {
    echo "<tr>
    <td>{$row['username']}</td>
    <td>{$row['email']}</td>
    <td>{$row['dob']}</td>
    <td>{$row['gender']}</td>
    <td>{$row['contact_number']}</td>
    <td>{$row['address']}</td>
    <td><a href='?delete={$row['patient_id']}' onclick=\"return confirm('Delete patient?')\">Delete</a></td>
    </tr>";
}
echo "</table>";
require '../includes/footer.php';
?>
