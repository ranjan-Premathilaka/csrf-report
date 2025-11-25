<?php
// dsc_transfer_action.php - verifies double-submit cookie
session_start();
if (!isset($_SESSION['user'])) {
    die('Login required.');
}
if (!isset($_COOKIE['csrf_token']) || !isset($_POST['csrf_token']) || $_COOKIE['csrf_token'] !== $_POST['csrf_token']) {
    die('CSRF validation failed (DSC).');
}
$amount = isset($_POST['amount']) ? htmlspecialchars($_POST['amount']) : '0';
echo '<h2>DSC Secure Transaction Successful</h2>';
echo '<p>Amount transferred: Rs. ' . $amount . '</p>';
echo '<p><a href="dsc_transfer.php">Back</a></p>';
?>
