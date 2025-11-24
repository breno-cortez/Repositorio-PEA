<?php
    // __DIR__ pega o diretório
    require_once __DIR__ . '/../routes.php';
    require_once __DIR__ . '/../app/helpers.php';
    require_once __DIR__ . '/../app/controllers/HomeController.php';
    require_once __DIR__ . '/../app/controllers/CadastrarAtividadeController.php';
    require_once __DIR__ . '/../app/controllers/DeletarController.php';
    require_once __DIR__ . '/../app/controllers/LoginController.php';
    require_once __DIR__ . '/../app/controllers/LogoutController.php';

    // Normalizar URI
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $method = $_SERVER['REQUEST_METHOD'];

    //Mandar para o controller/ação
    if(!isset($routes[$method][$uri])){
        http_response_code(404);
        echo "404 - Rota não encontrada";
        exit;
    }
    [$controller, $action] = $routes[$method][$uri];
    $instance = new $controller();
    echo $instance->$action();
?>