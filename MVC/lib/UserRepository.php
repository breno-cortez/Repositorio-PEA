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

    public function selectBVSenha(
        string $bv,
        string $password
    ): bool
    {
        $sql = "SELECT COUNT(BV_RA) as usuario 
        FROM pea.usuarios 
        WHERE BV_RA = :bv AND SENHA = :password";

        $stmtbv = $this->pdo->prepare($sql);
        $stmtbv->execute([
            ':bv' => $bv,
            ':password' => $password
        ]);

        $result = $stmtbv->fetch(PDO::FETCH_ASSOC);

        if ((int)$result['usuario'] > 0) {
            return true; // Usuário encontrado
        } else {
            return false; // Não encontrado
        }
    }
}