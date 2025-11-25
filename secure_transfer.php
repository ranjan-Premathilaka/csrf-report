<?php
// secure_transfer.php - form protected with Synchronizer Token Pattern (STP)
session_start();
if (!isset($_SESSION['user'])) {
    echo '<p>Please <a href="index.html">login</a> first.</p>';
    exit();
}
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$token = $_SESSION['csrf_token'];
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Secure Transfer (STP)</title></head><body>
<h2>Secure Transfer (Synchronizer Token Pattern)</h2>
<p>Logged in as: <?php echo htmlspecialchars($_SESSION['user']); ?></p>
<form action="secure_transfer_action.php" method="post">
    Amount: <input type="text" name="amount"><br><br>
    <input type="hidden" name="csrf_token" value="<?php echo $token; ?>">
    <button type="submit">Transfer</button>
</form>
<p><a href="logout.php">Logout</a></p>
</body></html>
