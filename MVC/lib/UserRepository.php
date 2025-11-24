<?php

class UserRepository{

    private $pdo;

    public function __construct(\PDO $db){        
        $this->pdo = $db;
    }

    public function selectTipo(
        string $bv
    ): array
    {
        $sql = "SELECT TIPO FROM pea.usuarios WHERE BV_RA = :bv;";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':bv' => $bv
        ]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}