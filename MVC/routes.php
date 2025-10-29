<?php
    /*
    Temos dois tipos de rotas: Get e Post.
        Get é para adquirir informações.
        Post é para colocar informações.
    */
    $routes = [
        'GET' => [
            '/' => ['HomeController', 'index'],
            '/comunidade' => ['ComunidadeController', 'comunidade']
        ]
    ];
?>