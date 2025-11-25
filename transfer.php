<?php
// transfer.php - vulnerable form (no CSRF protection)
session_start();
if (!isset($_SESSION['user'])) {
    echo '<p>Please <a href="index.html">login</a> first.</p>';
    exit();
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Vulnerable Transfer</title></head><body>
<h2>Vulnerable Transfer (No CSRF Protection)</h2>
<p>Logged in as: <?php echo htmlspecialchars($_SESSION['user']); ?></p>
<form action="transfer_action.php" method="post">
    Amount: <input type="text" name="amount"><br><br>
    <button type="submit">Transfer</button>
</form>
<p><a href="logout.php">Logout</a></p>
</body></html>
