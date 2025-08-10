<?php
require '../config/config.php';
require '../includes/header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (username, password_hash, role, email) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $password_hash, $role, $email);
    if ($stmt->execute()) {
        $uid = $stmt->insert_id;
        if ($role === 'patient') {
            $conn->query("INSERT INTO patient (user_id) VALUES ($uid)");
        } elseif ($role === 'doctor') {
            $conn->query("INSERT INTO doctor (user_id,spec_id) VALUES ($uid,1)");
        } elseif ($role === 'admin') {
            $conn->query("INSERT INTO admin (user_id) VALUES ($uid)");
        }
        echo "Registration successful. Please <a href='login.php'>login</a>.";
    } else echo "Error: ".$conn->error;
}
?>
<h2>Register</h2>
<form method="post">
Username: <input name="username" required>
Email: <input type="email" name="email" required>
Role:
<select name="role">
<option value="patient">Patient</option>
  // <option value="doctor">Doctor</option>
<option value="admin">Admin</option>
</select>
Password: <input type="password" name="password" required>
<button>Register</button>
</form>
<?php require '../includes/footer.php'; ?>
