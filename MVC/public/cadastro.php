<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
    <style>
        input{
            display: block;
            margin: 10px;
        }
    </style>
</head>
<body>
    <h1>Cadastrar Usuário</h1>
    <form action="processar_cadastro.php" method="post">
        <input type="text" name="full_name"
        placeholder="Nome Completo" required>
        <input type="text" name="username" placeholder="Username"
            required>
        <input type="email" name="email" placeholder="Email" 
        required>
        <input type="password" name="password" placeholder="Senha" 
        required>
        <button type="submit">Salvar</button>
    </form>
</body>
</html>