<?php
// Renderiza um view e faz injeção de variáveis que vem do data como uma variável view
    function render(string $view, array $data = []) : string{
        extract($data); // Cria variáveis com os nomes das chaves - Pega conteúdo de um php
        ob_start(); // Inicia o buffer de saída(Output Buffer)
        require __DIR__ . "/views/{$view}.php";
        return ob_get_clean(); // Encerra e limpa o buffer
    }

    function e($text) : string {
        return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
    }
?>