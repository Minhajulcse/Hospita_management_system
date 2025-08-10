<?php
require '../config/config.php';
require '../includes/auth_check.php';
require '../includes/header.php';
if ($_SESSION['role'] !== 'patient') die("Unauthorized");

$patient_id = $conn->query("SELECT patient_id FROM patient WHERE user_id={$_SESSION['user_id']}")->fetch_assoc()['patient_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $doctor_id = $_POST['doctor_id'];
    $date = $_POST['appointment_date'];
    $time = $_POST['appointment_time'];

    $conn->begin_transaction();
    try {
        $stmt = $conn->prepare("INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, status)
                                VALUES (?, ?, ?, ?, 'scheduled')");
        $stmt->bind_param("iiss", $patient_id, $doctor_id, $date, $time);
        $stmt->execute();
        $conn->commit();
        echo "<p>Appointment booked successfully!</p>";
    } catch (Exception $e) {
        $conn->rollback();
        echo "<p>Error booking appointment: " . $e->getMessage() . "</p>";
    }
}

$docs = $conn->query("SELECT d.doctor_id, u.username AS doctor_name, s.name AS specialization
                      FROM doctor d
                      JOIN users u ON d.user_id = u.user_id
                      JOIN doctor_specializations s ON d.spec_id = s.spec_id");
?>
<h2>Book Appointment</h2>
<form method="post">
Doctor:
<select name="doctor_id" required>
<?php while($row = $docs->fetch_assoc()) echo "<option value='{$row['doctor_id']}'>{$row['doctor_name']} ({$row['specialization']})</option>"; ?>
</select>
Date: <input type="date" name="appointment_date" required>
Time: <input type="time" name="appointment_time" required>
<button type="submit">Book</button>
</form>

<?php require '../includes/footer.php'; ?>
