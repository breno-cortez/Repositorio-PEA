<?php
    require_once __DIR__ . '/../../config.php';
    require_once __DIR__ . '/../../lib/Database.php';
    require_once __DIR__ . '/../../lib/UserRepository.php';
    session_start();
    $pdo = Database::connect($DB_HOST, $DB_NAME, $DB_USER, $DB_PASS);

    if(isset($_SESSION['bv']) && isset($_SESSION['password'])){
        $bv = $_SESSION['bv'];
        $password = $_SESSION['password'];
    } else{
        $bv = isset($_POST['username']) ? trim($_POST['username']) : null;
        $password = isset($_POST['password']) ? trim($_POST['password']) : null;
        $erros = [];

        if($bv === null || $bv === '') $erros[] = "BV é obrigatório";
        if($password === null || $password === '') $erros[] = "Senha é obrigatória";
        
        if($erros){
            echo "<h3>Erros:</h3><ul>";
            foreach($erros as $e){
                echo "<li>".$e."</li>";
            }
            echo "</ul><a href='/login'>Realizar login</a>";
            exit;
        }
        $_SESSION['bv'] = $bv;
        $_SESSION['password'] = $password;
    }

    try{
        $repouser = new UserRepository($pdo);
        if(!$repouser->selectBVSenha($bv, $password)){
            echo "<h3>Erro:</h3><ul>";
            echo "<li>BV ou senha incorretos</li>";
            echo "</ul><a href='/login'>Realizar login</a>";
            session_destroy();
            exit;
        }
        $tipo = $repouser->selectTipo(
            $bv
        );
    
    } catch(PDOException $e){
        echo "<p>Erro ao salvar: ".$e->getMessage()."</p>";
        exit;
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $titulo?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/resources/styles.css">
    <link rel="icon" type="image/x-icon" href="/resources/pea.ico">
    
</head>
<body class="body bg-dark">
<?php
    if (isset($_GET['mensagem'])) {
        ?>
        <script>
            alert("<?= htmlspecialchars($_GET['mensagem']) ?>");
        </script>
    <?php
    }
?>
<div class="container-fluid py-4 px-3 px-md-5">
    <div class="row d-flex justify-content-between align-items-center">
        <form action ="/logout" class="row d-flex justify-content-between align-items-center">
            <h1 class="text-center mb-4 col-12 col-md-10">
                Agenda de Atividades Escolares (PEA)
            </h1>
            <div class="col-12 col-md-2 d-flex justify-content-md-end justify-content-center mb-4">
                <button type="submit" class="btn btn-danger btn-md px-3 py-1">Logout</button>
            </div>
        </form>
    </div>
<?php if ($tipo[0]["TIPO"] === "Professor" || $tipo[0]["TIPO"] === "Coordenador"): ?>
    <!-- Professor -->
    <div class="card p-4 shadow-sm mb-4">
        <h4 class="text-center mb-4">Adicionar Nova Tarefa</h4>
        <form method="POST" class="row g-3 justify-content-center" action="/cadastrar">
            <!-- Nome -->
            <div class="col-12 col-md-3 d-flex flex-column align-items-center">
                <label class="form-label text-center" for="nome">Nome</label>
                <input type="text" name="nome" id="nome" class="form-control" required>
            </div>

            <!-- Data -->
            <div class="col-12 col-md-2 d-flex flex-column align-items-center">
                <label class="form-label text-center" for="data">Data</label>
                <input type="date" name="data" id="data" class="form-control" required>
            </div>

            <!-- Hora -->
            <div class="col-12 col-md-2 d-flex flex-column align-items-center">
                <label class="form-label text-center" for="hora">Hora</label>
                <input type="time" name="hora" id="hora" class="form-control" step="60" required>
            </div>

            <!-- Sala -->
            <div class="col-12 col-md-2 d-flex flex-column align-items-center">
                <label class="form-label text-center" for="sala">Sala</label>
                <input type="text" name="sala" id="sala" class="form-control" required>
            </div>

            <!-- Disciplinas -->
            <div class="col-12 col-md-2 d-flex flex-column align-items-center">
                <label class="form-label text-center" for="disciplina">Disciplina</label>
                <select name="disciplina" id="disciplina" class="form-control" required>
                    <option value="">Selecione...</option>
<?php
    require_once __DIR__ . '/../../lib/AtividadeRepository.php';
    try{
        $pdo = Database::connect($DB_HOST, $DB_NAME, $DB_USER, $DB_PASS);
        $repo = new AtividadeRepository($pdo);

        $disciplinas = $repo->selectDisciplinas();
        foreach ($disciplinas as $disciplina) {
            echo "<option value='" . $disciplina['id_disciplina'] . "'>" . $disciplina['nome'] . "</option>";
        }

    } catch(PDOException $e){
        echo "<option disabled>Erro ao carregar disciplinas</option>";
    }
?>
                </select>
            </div>

            <div class="col-12 text-center mt-3">
                <button type="submit" class="btn btn-dark px-5 py-2 w-100 w-md-auto">Adicionar Tarefa</button>
            </div>
        </form>
<?php endif; ?>

<?php if ($tipo[0]["TIPO"] === "Coordenador"): ?>
            <!-- Coordenador -->
        <div class="col-12 d-flex justify-content-center gap-3 mt-3">
            <a href=""><button type="button" class="btn btn-dark px-5 py-2 rounded-2">Cadastrar Turma</button></a>
            <a href=""><button type="button" class="btn btn-dark px-5 py-2 rounded-2">Cadastrar Disciplina</button></a>
        </div>
<?php endif; ?>
    </div>

<div class="card p-3 shadow-sm">
<div class="table-responsive">
    <table class="table table-hover align-middle table-vr ">
        <thead class="table-header-dark">
                <tr>
                    <th>Data</th>
                    <th>Hora</th>
                    <th>Atividade</th>
                    <th>Disciplina</th>
                    <th>Sala</th>
<?php
    if($tipo[0]["TIPO"] != "Aluno"){
        echo "<th>Ações</th>";
    }
?>
                </tr>
            </thead>
            <tbody>

<?php
    require_once __DIR__ . '/../../lib/AtividadeRepository.php';
    date_default_timezone_set('America/Sao_Paulo');

    try {
        $pdo = Database::connect($DB_HOST, $DB_NAME, $DB_USER, $DB_PASS);
        $repo = new AtividadeRepository($pdo);

        $atividades = $repo->select();

        foreach ($atividades as $atividade) {
            # Formatação da data
            $data = new DateTime($atividade['data_atividade']);
            $ano = $data->format('Y');
            $mes = $data->format('m');
            $dia = $data->format('d');

            # Veifica se o dia já passou
            if($data<new DateTime('today')){
                continue;
            }

            # Formatações condicionais
            if($ano == date('Y')){
                $ano = '';
                ## Formatação do mês e dia
            if($mes == date('m')){
                $mes = '';
                if($dia == date('d')){
                    $dia = 'Hoje ';
                } elseif($dia == date('d')+1){
                    $dia = 'Amanhã ';
                } else{
                    $dia = "Em ".$dia-date('d')." dias";
                }
            } else{
                $mes = '/'.$mes;
            }
            } else{
                $mes = '/'.$mes;
                $ano = '/'.$ano;
            }

            # Hora formatada
            $tempo = new DateTime($atividade['hora']);
            $tempo = $tempo->format('H:i');

            echo "<tr id='{$atividade['id_atividade']}'>";
            echo "<td>$dia$mes$ano</td>";
            echo "<td>$tempo</td>";
            echo "<td>{$atividade['nome']}</td>";
            echo "<td>{$atividade['disciplina']}</td>";
            echo "<td>{$atividade['sala']}</td>";
                       
            if($tipo[0]["TIPO"] != "Aluno"){
                echo "<td>
                    <form method='POST' action='/deletar' onsubmit=\"return confirm('Tem certeza que deseja deletar esta tarefa?');\">
                        <input type='hidden' name='id_atividade' id='id_atividade' value='{$atividade['id_atividade']}'>
                        <button type='submit' class='btn btn-sm btn-danger'>Deletar</button>
                    </form>
                </td>";
            }
            echo "</tr>";
        }
    } catch (PDOException $e) {
        echo "<tr><td colspan='4'>Erro ao carregar atividades</td></tr>";
    }
?>
            </tbody>
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-3">
                <h4 class="mb-2 mb-md-0 text-center text-md-start">Lista de Tarefas</h4>
<?php
            if($repo->selectAtividadesPendentes() > 0){
                if($repo->selectAtividadesPendentes() > 1){
                    $plural = "s";
                } else{
                    $plural = "";
                }
                echo "<div class='p'y-2 px-3 mb-3 rounded-2 bg-warning text-dark text-center'>
                        Você possui <strong>".$repo->selectAtividadesPendentes()."</strong> tarefa".$plural." pendente".$plural."!".
                        "</div>";
            }
?>
            </div>
        </table>
    </div>
</div>

</body>
</html>