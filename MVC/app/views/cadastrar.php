<?php
    require_once __DIR__ . '/../../config.php';
    require_once __DIR__ . '/../../lib/Database.php';
    require_once __DIR__ . '/../../lib/AtividadeRepository.php';

    $nome = isset($_POST['nome']) ? trim($_POST['nome']) : null;
    $data = isset($_POST['data']) ? trim($_POST['data']) : null;
    $hora = isset($_POST['hora']) ? trim($_POST['hora']) : null;
    $sala = isset($_POST['sala']) ? trim($_POST['sala']) : null;
    $disciplina = isset($_POST['disciplina']) ? trim($_POST['disciplina']) : null;

    $erros = [];
    if($nome === null || $nome === '') $erros[] = "Nome é obrigatório";
    if($data === null || $data === '') $erros[] = "Data é obrigatória";
    if($hora === null || $hora === '') $erros[] = "Hora é obrigatória";
    if($sala === null || $sala === '') $erros[] = "Sala é obrigatória";
    if($disciplina === null || $disciplina === '') $erros[] = "Disciplina é obrigatória";

    if($erros){
        echo "<h3>Erros:</h3><ul>";
        foreach($erros as $e){
            echo "<li>".$e."</li>";
        }
        echo "</ul><a href='/'>Voltar</a>";
        exit;
    }

    try{
        $pdo = Database::connect($DB_HOST, $DB_NAME, $DB_USER, $DB_PASS);     

        $repo = new AtividadeRepository($pdo);

        $id = $repo->insert(
            $nome, 
            $data,
            $hora,
            $sala,
            $disciplina
        );

    } catch(PDOException $e){
        echo "<p>Erro ao salvar: ".$e->getMessage()."</p>";
        exit;
    }
    $mensagem = urlencode("Atividade Cadastrada com Sucesso!");
    header("Location: /?mensagem=$mensagem");
    exit;

?>