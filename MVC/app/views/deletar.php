<?php
    require_once __DIR__ . '/../../config.php';
    require_once __DIR__ . '/../../lib/Database.php';
    require_once __DIR__ . '/../../lib/AtividadeRepository.php';

    $id_atividade = isset($_POST['id_atividade']) ? trim($_POST['id_atividade']) : null;
    $erros = [];
    if($id_atividade === null || $id_atividade === '') $erros[] = "ID não mencionado";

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

        $id = $repo->delete(
            $id_atividade
        );

    } catch(PDOException $e){
        echo "<p>Erro ao salvar: ".$e->getMessage()."</p>";
        exit;
    }
    ?>
    <script language="JavaScript">
    window.location = "/?mensagem=Atividade%20Deletada%20com%20Sucesso!";
</script>