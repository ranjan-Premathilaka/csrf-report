<?php
// transfer_action.php - vulnerable action
session_start();
if (!isset($_SESSION['user'])) {
    die('Login required.');
}
$amount = isset($_POST['amount']) ? htmlspecialchars($_POST['amount']) : '0';
// In a real app this would perform transfer logic. Here we just show result.
echo '<h2>Vulnerable action executed</h2>';
echo '<p>Amount transferred: Rs. ' . $amount . '</p>';
echo '<p><a href="transfer.php">Back</a></p>';
?>
