<?php

class UserRepository{

    private $pdo;

    public function __construct(\PDO $db){        
        $this->pdo = $db;
    }

    public function create(
        string $fullname,
        string $username,
        string $email,
        string $password
    ) : int 
    {
        $sql = "insert into users 
            (full_name, username, email, password_hash)
            values (:full_name, :username, :email, :password_hash)";
        $stmt = $this->pdo->prepare($sql);

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $stmt->execute([
            ':full_name' => $fullname,
            ':username' => $username,
            ':email' => $email,
            ':password_hash' => $passwordHash,
        ]);

        return (int)$this->pdo->lastInsertId();
    }

    public function update(
        int $id,
        string $fullname,
        string $username,
        string $email,
        string $password
    ){
        $sql = "update users
        set full_name = :full_name, username = :username, email = :email, password_hash = :password_hash
        where id = :id";
        $stmt = $this->pdo->prepare($sql);

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $stmt->execute([
            ':full_name' => $fullname,
            ':username' => $username,
            ':email' => $email,
            ':password_hash' => $passwordHash,
            ':id' => $id
        ]);
    }

    public function delete(
        int $id
    ){
        $sql = "delete from users where id=:id";
        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':id' => $id
        ]);
    }
}