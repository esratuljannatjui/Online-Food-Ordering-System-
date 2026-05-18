<?php

session_start();

require_once __DIR__ . '/database.php';

function redirect($route)
{
    header('Location: index.php?route=' . $route);
    exit;
}

function is_logged_in()
{
    return isset($_SESSION['user_id']);
}

function require_agent()
{
    if (!is_logged_in() || ($_SESSION['role'] ?? '') !== 'agent') {
        redirect('login');
    }
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function render($view, $data = [])
{
    extract($data);

    require __DIR__ . '/../app/Views/layout/header.php';
    require __DIR__ . '/../app/Views/' . $view . '.php';
    require __DIR__ . '/../app/Views/layout/footer.php';
}

function json_response($data, $statusCode = 200)
{
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function request_method()
{
    return $_SERVER['REQUEST_METHOD'] ?? 'GET';
}

