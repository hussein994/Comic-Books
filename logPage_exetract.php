<?php
require_once __DIR__.'/assets/PHP/databaseclass.php';

session_start();

$username = $_POST['Username'] ?? '';
$password = $_POST['password'] ?? '';

// Re-check on the server: the AJAX check in logPage.php can be bypassed by posting here directly.
$db = new databaseclass();
if ($username !== '' && $password !== '' && $db->verifyUser($username, $password)) {
    session_regenerate_id(true); // prevent session fixation
    $_SESSION['user'] = $username;
    header('Location: Post.php');
} else {
    header('Location: logPage.php');
}
exit;
