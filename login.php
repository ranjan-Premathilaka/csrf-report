<?php

session_start();
$user = isset($_POST['username']) ? $_POST['username'] : '';
$pass = isset($_POST['password']) ? $_POST['password'] : '';

if ($user === 'ranjan' && $pass === '2000') {
    $_SESSION['user'] = 'ranjan';

    
    $token = bin2hex(random_bytes(32));
   
    
    setcookie('csrf_token', $token, time()+3600, '/', '', false, false);


    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    header('Location: transfer.php');
    exit();
} else {
    echo 'Invalid credentials. Use ranjan / 2000';
}
?>
