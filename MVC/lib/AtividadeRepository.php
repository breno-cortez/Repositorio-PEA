<?php

class AtividadeRepository{

    private $pdo;

    public function __construct(\PDO $db){        
        $this->pdo = $db;
    }

    public function create(
        string $nome,
        string $data_atividade,
        string $hora,
        string $sala,
        string $disciplina
    ) : int 
    {
        $sql = "INSERT INTO ATIVIDADES(nome, data_atividade, hora, sala, id_disciplina)
            VALUES(:nome, :data_atividade, :hora, :sala, (SELECT ID_DISCIPLINA FROM DISCIPLINAS WHERE NOME = :disciplina))";
        $stmt = $this->pdo->prepare($sql);

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $stmt->execute([
            ':nome' => $nome,
            ':data_atividade' => $data_atividade,
            ':hora' => $hora,
            ':sala' => $sala,
            ':disciplina' => $disciplina
        ]);

        return (int)$this->pdo->lastInsertId();
    }

    public function delete(
        int $id
    ){
        $sql = "delete from atividades where id=:id";
        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':id' => $id
        ]);
    }
    public function select(): array
    {
        $sql = "SELECT id_atividade, nome, data_atividade, hora, sala
                FROM atividades";
        
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}