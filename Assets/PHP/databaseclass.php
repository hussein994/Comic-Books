<?php

class databaseclass
{
    private PDO $pdouser;
    private PDO $pdouploads;

    public function __construct()
    {
        $path = dirname(__FILE__);
        $this->pdouser = new PDO('sqlite:'.$path.'/../../dblog.sqlite');
        $this->pdouser->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->pdouser->exec("CREATE TABLE IF NOT EXISTS User
            (id INTEGER PRIMARY KEY AUTOINCREMENT,
             Username VARCHAR(255) NOT NULL UNIQUE,
             password VARCHAR(255) NOT NULL)"); // stores a password_hash() digest, never plaintext
        $this->pdouploads = new PDO('sqlite:'.$path.'/../../uploads.sqlite');
        $this->pdouploads->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function createUser(string $username, string $password): void
    {
        $statement = $this->pdouser->prepare('INSERT INTO User (Username, password) VALUES (:u, :p)');
        $statement->execute([':u' => $username, ':p' => password_hash($password, PASSWORD_DEFAULT)]);
    }

    public function verifyUser(string $username, string $password): bool
    {
        $statement = $this->pdouser->prepare('SELECT password FROM User WHERE Username = :u');
        $statement->execute([':u' => $username]);
        $hash = $statement->fetchColumn();
        // Always run password_verify so unknown users take the same time as wrong passwords.
        return password_verify($password, $hash ?: '$2y$10$invalidinvalidinvalidinvalidinvalidinvalidinvalidinva');
    }

    public function getUploads(): array
    {
        return $this->pdouploads->query('SELECT * FROM Uploads')->fetchAll();
    }

    public function getSomeUploads(): array
    {
        return $this->pdouploads->query('SELECT * FROM Uploads ORDER BY image_id DESC LIMIT 4 OFFSET 0')->fetchAll();
    }

    public function getIDUploads(int $id): array|false
    {
        // Prepared statement: the id is bound as data, so it cannot change the query (no SQL injection).
        $statement = $this->pdouploads->prepare('SELECT title, Image_URL FROM Uploads WHERE image_id = :id');
        $statement->execute([':id' => $id]);
        return $statement->fetch();
    }
}
