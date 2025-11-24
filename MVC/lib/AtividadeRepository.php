<?php

class AtividadeRepository{

    private $pdo;

    public function __construct(\PDO $db){        
        $this->pdo = $db;
    }

    public function insert(
        string $nome,
        string $data_atividade,
        string $hora,
        string $sala,
        string $disciplina
    ) : int 
    {
        $sql = "INSERT INTO ATIVIDADES(nome, data_atividade, hora, sala, id_disciplina)
            VALUES(:nome, :data_atividade, :hora, :sala, :id_disciplina)";
        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':nome' => $nome,
            ':data_atividade' => $data_atividade,
            ':hora' => $hora,
            ':sala' => $sala,
            ':id_disciplina' => $disciplina
        ]);

        return (int)$this->pdo->lastInsertId();
    }

    public function delete(
        int $id
    ){
        $sql = "delete from atividades where id_atividade=:id";
        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':id' => $id
        ]);
    }
    public function select(): array
    {
        $sql = "SELECT id_atividade, atividades.nome, data_atividade, hora, sala, disciplinas.nome as disciplina
        FROM atividades, disciplinas 
        WHERE atividades.ID_DISCIPLINA = disciplinas.ID_DISCIPLINA
        ORDER BY data_atividade ASC, hora ASC;";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function selectDisciplinas(): array
    {
        $sql = "SELECT id_disciplina, nome FROM disciplinas;";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function selectAtividadesPendentes(): int
    {
        $sql = "SELECT count(*) as total FROM atividades WHERE DATA_ATIVIDADE>=current_date();";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)$result['total'];
    }
}