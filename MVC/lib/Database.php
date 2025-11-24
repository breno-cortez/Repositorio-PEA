<?php

class Database {

    public static function criarDB(
        string $host,
        string $user,
        string $pass
    ){
        
    }

    public static function connect(
        string $host,
        string $db,
        string $user,
        string $pass
    ) : PDO {
        try{
            try{
                $dsn = "mysql:host={$host};
                    charset=utf8mb4";
                $pdo = new PDO($dsn, $user, $pass, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                    PDO::MYSQL_ATTR_MULTI_STATEMENTS => true
                ]);
                $stmt = $pdo->exec("CREATE DATABASE IF NOT EXISTS PEA");
                $stmt = $pdo->exec("USE PEA");
                $sql = file_get_contents(__DIR__ . "/../model/PEA.sql");
                $stmt = $pdo->exec($sql);
            }
            catch (PDOException $e){
                echo "<p>Erro ao salvar: ".htmlspecialchars($e->getMessage())."</p>";
                exit;
            }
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