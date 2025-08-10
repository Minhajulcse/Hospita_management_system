<?php
require '../config/config.php';
require '../includes/auth_check.php';
require '../includes/header.php';
if ($_SESSION['role'] !== 'patient') die("Unauthorized");

$patient_id = $conn->query("SELECT patient_id FROM patient WHERE user_id={$_SESSION['user_id']}")->fetch_assoc()['patient_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $msg = $_POST['message'];
    $stmt = $conn->prepare("INSERT INTO contact_us (patient_id, message) VALUES (?, ?)");
    $stmt->bind_param("is", $patient_id, $msg);
    if ($stmt->execute()) {
        echo "<p>Message sent!</p>";
    } else {
        echo "<p>Error: {$conn->error}</p>";
    }
}
?>
<h2>Contact Us</h2>
<form method="post">
Message:<br>
<textarea name="message" required></textarea><br>
<button type="submit">Send</button>
</form>
<?php require '../includes/footer.php'; ?>
