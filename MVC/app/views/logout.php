<?php
    session_start();
    session_destroy();
    header("Location: /login?mensagem=Logout realizado com sucesso.");
?>