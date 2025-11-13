<?php
class Tarefa {
    private $arquivo = "public/tarefas.json";

    public function listar() {
        if (!file_exists($this->arquivo)) {
            file_put_contents($this->arquivo, json_encode([]));
        }
        return json_decode(file_get_contents($this->arquivo), true);
    }

    public function adicionar($dados) {
        $tarefas = $this->listar();

        // Cria um ID único para cada tarefa
        $tarefas[] = [
            "id" => uniqid(),
            "dia" => $dados["dia"],
            "mes" => $dados["mes"],
            "ano" => $dados["ano"],
            "materia" => $dados["materia"],
            "tipo" => $dados["tipo"]
        ];

        file_put_contents($this->arquivo, json_encode($tarefas, JSON_PRETTY_PRINT));
    }

    public function excluir($id) {
        $tarefas = $this->listar();

        // Mantém apenas as tarefas com ID diferente do selecionado
        $tarefas = array_filter($tarefas, fn($t) => $t['id'] !== $id);

        file_put_contents($this->arquivo, json_encode(array_values($tarefas), JSON_PRETTY_PRINT));
    }
}
