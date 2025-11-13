<?php
require_once 'app/models/Tarefa.php';

class TarefaController {
    private $model;

    public function __construct() {
        $this->model = new Tarefa();
    }

    public function index() {
        $tarefas = $this->model->listar();
        include 'app/views/header.php';
        include 'app/views/tarefas/index.php';
        include 'app/views/footer.php';
    }

    public function adicionar($dados) {
        $dia = (int)$dados['dia'];
        $mes = (int)$dados['mes'];
        $ano = (int)$dados['ano'];
    
        // Calcula o número máximo de dias do mês informado
        $maxDias = cal_days_in_month(CAL_GREGORIAN, $mes, $ano);
    
        // Se o dia for inválido, mostra erro simples (ou redireciona)
        if ($dia < 1 || $dia > $maxDias) {
            echo "<script>alert('O mês selecionado possui apenas $maxDias dias. Verifique a data.'); window.history.back();</script>";
            exit;
        }
    
        // Chama o model para salvar
        $this->model->adicionar($dados);
    
        // Redireciona após salvar
        header("Location: index.php");
        exit;
    }
    

    public function excluir($id) {
        $this->model->excluir($id);
        header("Location: index.php");
        exit;
    }
}
 