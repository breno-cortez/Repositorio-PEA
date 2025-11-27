<?php
session_start();

if (isset($_GET['acao']) && $_GET['acao'] === 'logout') {
    session_unset();  
    session_destroy();
    header("Location: index.php?mensagem=Logout realizado com sucesso!");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <form action="/" method="post">
        <h1>Login</h1>
        <label for="username">BV:</label>
        <input type="text" id="username" name="username" required>
        <label for="password">Senha:</label>
        <input type="password" id="password" name="password" required>
        <button type="submit">Entrar</button>
    </form>

    <?php
        if (isset($_SESSION['bv']) && isset($_SESSION['password'])) {
        ?>
        <script>
            window.location.href = "/login";
            if (confirm("Deseja sair do seu usuário?")) {
                window.location.href = "/logout";
            } else{
                window.location.href = "/";
            }
        </script>
        <?php
        } else{
        if (isset($_GET['mensagem'])) {
            ?>
            <script>
                alert("<?= htmlspecialchars($_GET['mensagem']) ?>");
            </script>
        <?php }} ?>

</body>
</html>
