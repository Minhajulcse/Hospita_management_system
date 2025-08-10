<?php
if (!isset($_SESSION['user_id'])) {
    header("Location: /hospital-management/public/login.php");
    exit;
}
