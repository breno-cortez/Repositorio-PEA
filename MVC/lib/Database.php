<?php

class Database {

    public static function connect(
        string $host,
        string $db,
        string $user,
        string $pass
    ) : PDO {
        try{       
        $dsn = "mysql:host={$host};
            dbname={$db};
            charset=utf8mb4";
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }catch (PDOException $e){

        echo "<p>Erro ao salvar: ".htmlspecialchars($e->getMessage())."</p>";
        exit;
    }

        return $pdo;
    }

}