<?php
require '../config/config.php';
require '../includes/header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $pw = $_POST['password'];
    $stmt = $conn->prepare("SELECT user_id, password_hash, role FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->bind_result($uid, $hash, $role);
    if ($stmt->fetch() && password_verify($pw, $hash)) {
        $_SESSION['user_id'] = $uid;
        $_SESSION['role'] = $role;
        header("Location: ../$role/dashboard.php");
        exit;
    } else {
        echo "<p style='color:red'>Invalid username or password</p>";
    }
}
?>
<h2>Login</h2>
<form method="post">
Username: <input name="username" required>
Password: <input type="password" name="password" required>
<button>Login</button>
</form>
<?php require '../includes/footer.php'; ?>
