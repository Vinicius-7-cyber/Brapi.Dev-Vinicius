<?php

    header("Access-Control-Allow-Origin: *");
    header("Content-Type: application/json; charset=UTF-8");
    header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit();
    }

    require_once __DIR__ . '/../config/database.php';
    require_once __DIR__ . '/../src/Services/BrapiService.php';
    require_once __DIR__ . '/../src/Controllers/AlertController.php';

    $method = $_SERVER['REQUEST_METHOD'];
    $path   = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

    $alertController = new AlertController($pdo);
    $brapiService    = new BrapiService();

    if ($method === 'GET' && $path === '/api/cotacao') {
        $ticker = $_GET['ticker'] ?? 'PETR4';
        $dados  = $brapiService->buscarCotacao($ticker);
        echo json_encode($dados);   
        exit();
    }   

    if ($method === 'GET' && $path === '/api/alertas') {
        $alertController->listar();
        exit();
    }

    if ($method === 'POST' && $path === '/api/alertas') {
        $alertController->criar();
        exit();
    }

    if ($method === 'DELETE' && $path === '/api/alertas') {
        $id = $_GET['id'] ?? null; 
        $alertController->deletar($id);
        exit();
    }

    http_response_code(404);
    echo json_encode(['sucesso' => false, 'mensagem' => 'Requisição inválida']);

?>