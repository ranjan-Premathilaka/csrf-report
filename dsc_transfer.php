<?php
// dsc_transfer.php - Double-Submit Cookie Pattern form
session_start();
if (!isset($_SESSION['user'])) {
    echo '<p>Please <a href="index.html">login</a> first.</p>';
    exit();
}
$cookie_token = isset($_COOKIE['csrf_token']) ? $_COOKIE['csrf_token'] : '';
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>DSC Transfer</title></head><body>
<h2>Double-Submit Cookie Pattern</h2>
<p>Logged in as: <?php echo htmlspecialchars($_SESSION['user']); ?></p>
<form action="dsc_transfer_action.php" method="post">
    Amount: <input type="text" name="amount"><br><br>
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($cookie_token); ?>">
    <button type="submit">Transfer</button>
</form>
<p><a href="logout.php">Logout</a></p>
</body></html>
