<?php

    require_once __DIR__ . '/../config.php';
    require_once __DIR__ . '/../lib/Database.php';
    require_once __DIR__ . '/../lib/AtividadeRepository.php';

    $fullname = isset($_POST['full_name']) ? trim($_POST['full_name']) : null;
    $username = isset($_POST['username']) ? trim($_POST['username']) : null;
    $email = isset($_POST['email']) ? trim($_POST['email']) : null;
    $password = isset($_POST['password']) ? trim($_POST['password']) : null;

    $erros = [];
    if($fullname === '') $erros[] = "Nome é obrigatório";
    if($username === '') $erros[] = "Username é obrigatório";
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) $erros[] = "Email inválido";
    if($password === '') $erros[] = "Senha é obrigatória";

    if($erros){
        echo "<h3>Erros:</h3><ul>";
        foreach($erros as $e){
            echo "<li>".$e."</li>";
        }
        echo "</ul><a href='cadastro.php'>Voltar</a>";
        exit;
    }

    try{
        $pdo = Database::connect($DB_HOST, $DB_NAME, $DB_USER, $DB_PASS);     

        $repo = new AtividadeRepository($pdo);

        $id = $repo->create(
            $fullname, 
            $username,
            $email,
            $password
        );

        echo "<p>Usuario cadastrado com sucesso! ID: {$id}</p>";
        echo "<p><a href='cadastro.php'>Cadastrar outro</a>
        <br><a href='update.php'>Atualizar outro</a>
        <br><a href='delete.php'>Deletar outro</a></p>";

    } catch(PDOException $e){
        echo "<p>Erro ao salvar: ".$e->getMessage()."</p>";
    }