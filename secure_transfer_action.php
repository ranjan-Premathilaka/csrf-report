<?php
// secure_transfer_action.php - verifies STP token
session_start();
if (!isset($_SESSION['user'])) {
    die('Login required.');
}
if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die('CSRF validation failed (STP).');
}
$amount = isset($_POST['amount']) ? htmlspecialchars($_POST['amount']) : '0';
echo '<h2>STP Secure Transaction Successful</h2>';
echo '<p>Amount transferred: Rs. ' . $amount . '</p>';
echo '<p><a href="secure_transfer.php">Back</a></p>';
?>
