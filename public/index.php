<?php

error_reporting(E_ALL);
ini_set('display_errors', '0');
date_default_timezone_set('Asia/Shanghai');

if (version_compare(PHP_VERSION, '8.1.0', '<')) {
    header('Content-Type: text/html; charset=utf-8');
    echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>环境错误</title></head><body style="font-family:sans-serif;background:#f5f5f5;margin:0;padding:50px"><div style="max-width:600px;margin:0 auto;background:#fff;padding:40px;border:1px solid #ddd;text-align:center"><h1 style="color:#e74c3c">PHP版本过低</h1><p>当前PHP版本：' . PHP_VERSION . '<br>系统要求PHP >= 8.1.0</p></div></body></html>';
    exit;
}

define('ROOT_PATH', dirname(__DIR__) . '/');
define('APP_PATH', ROOT_PATH . 'app/');
define('CONFIG_PATH', ROOT_PATH . 'config/');
define('PUBLIC_PATH', __DIR__ . '/');

if (!file_exists(ROOT_PATH . 'install.sql')) {
    header('Content-Type: text/html; charset=utf-8');
    echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>部署错误</title></head><body style="font-family:sans-serif;background:#f5f5f5;margin:0;padding:50px"><div style="max-width:600px;margin:0 auto;background:#fff;padding:40px;border:1px solid #ddd;text-align:center"><h1 style="color:#e74c3c">目录绑定错误</h1><p>未检测到 install.sql 文件。<br>请将网站根目录绑定到 <strong>/public</strong> 目录。</p><p style="margin-top:20px;font-size:13px;color:#999">Nginx 示例：root /path/to/project/public;</p></div></body></html>';
    exit;
}

spl_autoload_register(function ($class) {
    $prefix = 'app\\';
    $baseDir = APP_PATH;
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

$routes = [
    'GET' => [
        '/' => ['Index', 'index'],
        '/license-query' => ['Index', 'licenseQuery'],
        '/documents' => ['Index', 'documents'],
        '/lang' => ['Index', 'switchLang'],

        '/login' => ['User', 'login'],
        '/register' => ['User', 'register'],
        '/logout' => ['User', 'logout'],
        '/dashboard' => ['User', 'dashboard'],
        '/workplace' => ['User', 'workplace'],
        '/user/products' => ['User', 'products'],
        '/user/my-products' => ['User', 'myProducts'],
        '/user/balance' => ['User', 'balance'],
        '/user/settings' => ['User', 'settings'],
        '/user/feedback' => ['User', 'feedback'],
        '/download' => ['User', 'download'],

        '/admin/login' => ['Admin', 'login'],
        '/admin/logout' => ['Admin', 'logout'],
        '/admin/dashboard' => ['Admin', 'dashboard'],
        '/admin/users' => ['Admin', 'users'],
        '/admin/products' => ['Admin', 'products'],
        '/admin/licenses' => ['Admin', 'licenses'],
        '/admin/orders' => ['Admin', 'orders'],
        '/admin/settings' => ['Admin', 'settings'],

        '/captcha' => ['Captcha', 'generate'],
    ],
    'POST' => [
        '/user/dologin' => ['User', 'dologin'],
        '/user/doregister' => ['User', 'doregister'],
        '/user/updateSettings' => ['User', 'updateSettings'],
        '/user/submitFeedback' => ['User', 'submitFeedback'],
        '/user/buyProduct' => ['User', 'buyProduct'],

        '/admin/dologin' => ['Admin', 'dologin'],
        '/admin/addProduct' => ['Admin', 'addProduct'],
        '/admin/editProduct' => ['Admin', 'editProduct'],
        '/admin/deleteProduct' => ['Admin', 'deleteProduct'],
        '/admin/uploadProductFile' => ['Admin', 'uploadProductFile'],
        '/admin/deleteProductFile' => ['Admin', 'deleteProductFile'],
        '/admin/createFeatureCode' => ['Admin', 'createFeatureCode'],
        '/admin/updateFeatureCodeStatus' => ['Admin', 'updateFeatureCodeStatus'],
        '/admin/saveSettings' => ['Admin', 'saveSettings'],
    ],
];

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$basePath = $scriptName ? dirname($scriptName) : '';
if ($basePath && $basePath !== '/' && $basePath !== '\\' && strpos($uri, $basePath) === 0) {
    $uri = substr($uri, strlen($basePath));
}
$uri = '/' . ltrim($uri, '/');
if ($uri === '//') {
    $uri = '/';
}

$matched = $routes[$method][$uri] ?? null;

if (!$matched && $method === 'POST') {
    $matched = $routes['GET'][$uri] ?? null;
}

if (!$matched) {
    http_response_code(404);
    $back = $_SERVER['HTTP_REFERER'] ?? '/';
    echo '<!DOCTYPE html><html lang="zh"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>页面不存在</title><style>body{font-family:-apple-system,sans-serif;background:#f5f7fa;margin:0;padding:0;display:flex;align-items:center;justify-content:center;min-height:100vh}.wrap{text-align:center}.code{font-size:96px;font-weight:700;color:#667eea;margin:0}.msg{color:#64748b;margin:16px 0 24px;font-size:16px}.btn{display:inline-block;padding:10px 28px;background:#667eea;color:#fff;text-decoration:none;border:none;cursor:pointer;font-size:14px}input[type=button]{font-family:inherit}</style></head><body><div class="wrap"><h1 class="code">404</h1><p class="msg">抱歉，您访问的页面不存在</p><button onclick="history.back()" class="btn">返回上一页</button></div></body></html>';
    exit;
}

try {
    [$controllerName, $action] = $matched;
    $controllerClass = 'app\\controller\\' . $controllerName;

    if (!class_exists($controllerClass)) {
        throw new \RuntimeException("控制器 {$controllerClass} 不存在");
    }

    $controller = new $controllerClass();

    if (!method_exists($controller, $action)) {
        throw new \RuntimeException("方法 {$action} 不存在于 {$controllerClass}");
    }

    $result = $controller->$action();
    if (is_string($result)) {
        echo $result;
    }
} catch (\Throwable $e) {
    http_response_code(500);
    $back = $_SERVER['HTTP_REFERER'] ?? '/';
    echo '<!DOCTYPE html><html lang="zh"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>服务器错误</title><style>body{font-family:-apple-system,sans-serif;background:#f5f7fa;margin:0;padding:0;display:flex;align-items:center;justify-content:center;min-height:100vh}.wrap{max-width:600px;text-align:center}.code{font-size:72px;font-weight:700;color:#e74c3c;margin:0}.msg{color:#64748b;margin:16px 0 24px;font-size:16px}.detail{background:#fff;border:1px solid #e2e8f0;padding:16px;text-align:left;font-family:monospace;font-size:12px;color:#475569;max-height:200px;overflow:auto;margin-bottom:20px}.btn{display:inline-block;padding:10px 28px;background:#667eea;color:#fff;text-decoration:none;border:none;cursor:pointer;font-size:14px}</style></head><body><div class="wrap"><h1 class="code">500</h1><p class="msg">服务器内部错误</p><div class="detail">' . htmlspecialchars($e->getMessage()) . '</div><button onclick="history.back()" class="btn">返回上一页</button></div></body></html>';
}
