<?php
require '../config/config.php';
require '../includes/auth_check.php';
require '../includes/header.php';
if ($_SESSION['role'] !== 'doctor') die("Unauthorized");

$doctor_id = $conn->query("SELECT doctor_id FROM doctor WHERE user_id={$_SESSION['user_id']}")->fetch_assoc()['doctor_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_id = $_POST['patient_id'];
    $diagnosis = $_POST['diagnosis'];
    $treatment = $_POST['treatment'];
    $record_date = $_POST['record_date'];
    $stmt = $conn->prepare("INSERT INTO medical_history (patient_id, doctor_id, diagnosis, treatment, record_date) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iisss", $patient_id, $doctor_id, $diagnosis, $treatment, $record_date);
    if ($stmt->execute()) {
        echo "<p>Medical history added!</p>";
    } else {
        echo "<p>Error: {$conn->error}</p>";
    }
}

// List patients for dropdown (from recent appointments)
$result = $conn->query("SELECT DISTINCT p.patient_id, u.username
    FROM appointments a
    JOIN patient p ON a.patient_id=p.patient_id
    JOIN users u ON p.user_id=u.user_id
    WHERE a.doctor_id=$doctor_id ORDER BY u.username");
?>
<h2>Add Medical History for Patient</h2>
<form method="post">
Patient:
<select name="patient_id" required>
<?php while ($row = $result->fetch_assoc()) echo "<option value='{$row['patient_id']}'>{$row['username']}</option>"; ?>
</select>
Diagnosis: <input name="diagnosis" required>
Treatment: <input name="treatment" required>
Date: <input type="date" name="record_date" required>
<button type="submit">Add</button>
</form>
<?php require '../includes/footer.php'; ?>
