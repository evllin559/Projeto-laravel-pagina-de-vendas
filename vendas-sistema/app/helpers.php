<?php

function dd($data)
{
    echo '<pre>';
    var_dump($data);
    echo '</pre>';
    exit;
}

function view($view, $data = [])
{
    extract($data);
    $viewPath = BASE_PATH . '/views/' . str_replace('.', '/', $view) . '.php';
    
    if (!file_exists($viewPath)) {
        die("View não encontrada: $viewPath");
    }
    
    require_once $viewPath;
}

function redirect($path)
{
    header("Location: /vendas-sistema{$path}");
    exit;
}

function route($name, $params = [])
{
    $routes = [
        'login' => '/login',
        'register' => '/register',
        'logout' => '/logout',
        'vendas.index' => '/vendas',
        'vendas.criar' => '/vendas/criar',
        'vendas.detalhes' => '/vendas/' . ($params['id'] ?? ''),
        'vendas.editar' => '/vendas/' . ($params['id'] ?? '') . '/editar',
        'clientes.index' => '/clientes',
        'clientes.criar' => '/clientes/criar',
        'produtos.index' => '/produtos',
        'produtos.criar' => '/produtos/criar',
    ];
    
    return $routes[$name] ?? '#';
}

function formatMoney($value)
{
    return 'R$ ' . number_format($value, 2, ',', '.');
}

function formatDate($date)
{
    if (empty($date)) return '-';
    return date('d/m/Y', strtotime($date));
}

function formatDateTime($date)
{
    if (empty($date)) return '-';
    return date('d/m/Y H:i', strtotime($date));
}

function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf($token)
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function old($key, $default = '')
{
    return $_SESSION['old_input'][$key] ?? $default;
}

function getUser()
{
    return $_SESSION['user'] ?? null;
}

function isAuthenticated()
{
    return isset($_SESSION['user']);
}

function alert($type, $message)
{
    $_SESSION['alert'] = ['type' => $type, 'message' => $message];
}

function getAlert()
{
    if (isset($_SESSION['alert'])) {
        $alert = $_SESSION['alert'];
        unset($_SESSION['alert']);
        return $alert;
    }
    return null;
}
