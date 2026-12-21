<?php
require_once __DIR__.'/databaseclass.php';

$username = $_POST['Username'] ?? '';
$password = $_POST['password'] ?? '';

$ok = true;
$messages = array();

if ($username === '') {
    $ok = false;
    $messages[] = 'Username cannot be empty!';
}

if ($password === '') {
    $ok = false;
    $messages[] = 'Password cannot be empty!';
}

if ($ok) {
    $db = new databaseclass();
    if ($db->verifyUser($username, $password)) {
        $messages[] = 'Successful login!';
    } else {
        $ok = false;
        // Same message for unknown user and wrong password: no username enumeration.
        $messages[] = 'Incorrect username/password combination!';
    }
}

header('Content-Type: application/json');
echo json_encode(array('ok' => $ok, 'messages' => $messages));
