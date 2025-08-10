<?php
require '../config/config.php';
require '../includes/auth_check.php';
require '../includes/header.php';
if ($_SESSION['role'] !== 'admin') die("Unauthorized");

// Add Doctor
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $qualification = $_POST['qualification'];
    $contact_number = $_POST['contact_number'];
    $address = $_POST['address'];
    $spec_id = $_POST['spec_id'];
    $pw = password_hash('doctor123', PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (username, password_hash, role, email) VALUES (?,?, 'doctor',?)");
    $stmt->bind_param("sss", $username, $pw, $email);
    if ($stmt->execute()) {
        $uid = $stmt->insert_id;
        $stmt2 = $conn->prepare("INSERT INTO doctor (user_id, spec_id, qualification, contact_number, address) VALUES (?, ?, ?, ?, ?)");
        $stmt2->bind_param("iisss", $uid, $spec_id, $qualification, $contact_number, $address);
        $stmt2->execute();
        echo "<p>Doctor added.</p>";
    } else {
        echo "<p>Error: {$conn->error}</p>";
    }
}

// Delete Doctor
if (isset($_GET['delete'])) {
    $doctor_id = intval($_GET['delete']);
    $conn->query("DELETE FROM doctor WHERE doctor_id=$doctor_id");
    echo "<p>Doctor deleted.</p>";
}

// List Doctors
$res = $conn->query("SELECT d.doctor_id, u.username, u.email, ds.name AS specialization, d.qualification, d.contact_number, d.address
    FROM doctor d
    JOIN users u ON d.user_id = u.user_id
    JOIN doctor_specializations ds ON d.spec_id = ds.spec_id");

echo "<h2>Manage Doctors</h2><table>
<tr>
<th>Username</th><th>Email</th><th>Specialization</th>
<th>Qualification</th><th>Contact</th><th>Address</th><th>Action</th>
</tr>";
while ($row = $res->fetch_assoc()) {
    echo "<tr>
    <td>{$row['username']}</td>
    <td>{$row['email']}</td>
    <td>{$row['specialization']}</td>
    <td>{$row['qualification']}</td>
    <td>{$row['contact_number']}</td>
    <td>{$row['address']}</td>
    <td><a href='?delete={$row['doctor_id']}'
        onclick=\"return confirm('Are you sure?')\">Delete</a></td>
    </tr>";
}
echo "</table>";

$specs = $conn->query("SELECT spec_id,name FROM doctor_specializations");
?>
<h3>Add Doctor</h3>
<form method="post">
Username: <input name="username" required>
Email: <input name="email" type="email" required>
Qualification: <input name="qualification">
Contact Number: <input name="contact_number">
Address: <input name="address">
Specialization:
<select name="spec_id">
<?php while ($s = $specs->fetch_assoc()) echo "<option value='{$s['spec_id']}'>{$s['name']}</option>"; ?>
</select>
<button name="add" type="submit">Add</button>
</form>
<?php require '../includes/footer.php'; ?>
