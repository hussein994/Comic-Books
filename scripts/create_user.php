<?php
// Create a login for local testing. The password is hashed with password_hash() before it is stored.
// Usage: php scripts/create_user.php <username>   (the password is read from the prompt, not the command line)
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once __DIR__.'/../Assets/PHP/databaseclass.php';

$username = $argv[1] ?? '';
if ($username === '') { fwrite(STDERR, "Usage: php scripts/create_user.php <username>\n"); exit(1); }

echo 'Password (8+ characters): ';
system('stty -echo'); $password = trim((string) fgets(STDIN)); system('stty echo'); echo "\n";
if (strlen($password) < 8) { fwrite(STDERR, "Password must be at least 8 characters.\n"); exit(1); }

(new databaseclass())->createUser($username, $password);
echo "User '$username' created.\n";
