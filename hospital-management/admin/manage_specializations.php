<?php
require '../config/config.php';
require '../includes/auth_check.php';
require '../includes/header.php';
if ($_SESSION['role'] !== 'admin') die("Unauthorized");

// Add specialization
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $name = $_POST['name'];
    $stmt = $conn->prepare("INSERT INTO doctor_specializations (name) VALUES (?)");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    echo "<p>Specialization added.</p>";
}
// Delete specialization
if (isset($_GET['delete'])) {
    $spec_id = intval($_GET['delete']);
    $conn->query("DELETE FROM doctor_specializations WHERE spec_id=$spec_id");
    echo "<p>Specialization deleted.</p>";
}
// List specializations
$res = $conn->query("SELECT * FROM doctor_specializations");
echo "<h2>Manage Specializations</h2>
<table>
<tr><th>Name</th><th>Action</th></tr>";
while ($row = $res->fetch_assoc()) {
    echo "<tr><td>{$row['name']}</td>
    <td><a href='?delete={$row['spec_id']}' onclick=\"return confirm('Delete specialization?')\">Delete</a></td>
    </tr>";
}
echo "</table>";
?>
<h3>Add Specialization</h3>
<form method="post">
Name: <input name="name" required>
<button name="add" type="submit">Add</button>
</form>
<?php require '../includes/footer.php'; ?>
