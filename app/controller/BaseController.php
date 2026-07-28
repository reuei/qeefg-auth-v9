<?php

namespace app\controller;

class BaseController
{
    protected ?\PDO $db = null;
    protected array $config = [];

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params([
                'lifetime' => 86400,
                'path' => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            session_start();
        }

        $configFile = CONFIG_PATH . 'database.php';
        if (file_exists($configFile)) {
            $this->config = require $configFile;
        }

        $this->initDatabase();
    }

    protected function initDatabase(): void
    {
        if (empty($this->config['db'])) {
            return;
        }

        $db = $this->config['db'];
        $dsn = "mysql:host={$db['host']};port={$db['port']};dbname={$db['dbname']};charset={$db['charset']}";

        try {
            $this->db = new \PDO($dsn, $db['username'], $db['password'], [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                \PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (\PDOException $e) {
        }
    }

    protected function setToast(string $msg, string $type = 'info'): void
    {
        $_SESSION['__toast'] = ['msg' => $msg, 'type' => $type];
    }

    protected function consumeToast(): ?array
    {
        $toast = $_SESSION['__toast'] ?? null;
        unset($_SESSION['__toast']);
        return $toast;
    }

    protected function render(string $template, array $data = [], string $layout = 'layout'): string
    {
        $data['user'] = $this->getUser();
        $data['admin'] = $this->getAdmin();
        $data['siteSettings'] = $this->getSiteSettings();
        $data['currentUrl'] = $_SERVER['REQUEST_URI'] ?? '/';
        $data['lang'] = $_COOKIE['lang'] ?? 'zh';
        $data['theme'] = $_COOKIE['theme'] ?? 'light';
        $data['toast'] = $this->consumeToast();
        $data['isAdminPage'] = false;

        extract($data, EXTR_SKIP);

        $templateFile = APP_PATH . 'view/' . $template . '.php';
        if (!file_exists($templateFile)) {
            return $this->showError('模板文件不存在：' . $template);
        }

        ob_start();
        include $templateFile;
        $content = ob_get_clean();

        ob_start();
        include APP_PATH . 'view/' . $layout . '.php';
        $layoutHtml = ob_get_clean();

        return $layoutHtml;
    }

    protected function renderUser(string $template, array $data = []): string
    {
        $data['user'] = $this->getUser();
        $data['admin'] = $this->getAdmin();
        $data['siteSettings'] = $this->getSiteSettings();
        $data['currentUrl'] = $_SERVER['REQUEST_URI'] ?? '/';
        $data['lang'] = $_COOKIE['lang'] ?? 'zh';
        $data['theme'] = $_COOKIE['theme'] ?? 'light';
        $data['toast'] = $this->consumeToast();
        $data['isAdminPage'] = false;
        $data['activeMenu'] = $data['activeMenu'] ?? '';
        $data['subMenu'] = $data['subMenu'] ?? '';

        extract($data, EXTR_SKIP);

        $templateFile = APP_PATH . 'view/' . $template . '.php';
        ob_start();
        include $templateFile;
        $content = ob_get_clean();

        ob_start();
        include APP_PATH . 'view/user/layout.php';
        $layoutHtml = ob_get_clean();

        return $layoutHtml;
    }

    protected function renderAdmin(string $template, array $data = []): string
    {
        $data['user'] = $this->getUser();
        $data['admin'] = $this->getAdmin();
        $data['siteSettings'] = $this->getSiteSettings();
        $data['currentUrl'] = $_SERVER['REQUEST_URI'] ?? '/';
        $data['lang'] = $_COOKIE['lang'] ?? 'zh';
        $data['theme'] = $_COOKIE['theme'] ?? 'light';
        $data['toast'] = $this->consumeToast();
        $data['isAdminPage'] = true;
        $data['activeMenu'] = $data['activeMenu'] ?? '';
        $data['subMenu'] = $data['subMenu'] ?? '';

        extract($data, EXTR_SKIP);

        $templateFile = APP_PATH . 'view/' . $template . '.php';
        ob_start();
        include $templateFile;
        $content = ob_get_clean();

        ob_start();
        include APP_PATH . 'view/admin/layout.php';
        $layoutHtml = ob_get_clean();

        return $layoutHtml;
    }

    protected function getSiteSettings(): array
    {
        $settings = $this->config['site'] ?? [];
        if ($this->db) {
            try {
                $prefix = $this->config['db']['prefix'];
                $stmt = $this->db->query("SELECT setting_key, setting_value FROM {$prefix}settings");
                while ($row = $stmt->fetch()) {
                    $settings[$row['setting_key']] = $row['setting_value'];
                }
            } catch (\Throwable $e) {
            }
        }
        return $settings;
    }

    protected function json(array $data): void
    {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    protected function success($data = null, string $msg = '操作成功'): void
    {
        $this->json([
            'code' => 1,
            'msg' => $msg,
            'data' => $data,
        ]);
    }

    protected function error(string $msg = '操作失败'): void
    {
        $this->json([
            'code' => 0,
            'msg' => $msg,
            'data' => null,
        ]);
    }

    protected function checkLogin(): bool
    {
        return !empty($_SESSION['user_id']);
    }

    protected function checkAdminLogin(): bool
    {
        return !empty($_SESSION['admin_id']);
    }

    protected function requireLogin(): void
    {
        if (!$this->checkLogin()) {
            $this->setToast('请先登录', 'warning');
            $this->redirect('/login');
        }
    }

    protected function requireAdminLogin(): void
    {
        if (!$this->checkAdminLogin()) {
            $this->redirect('/admin/login');
        }
    }

    protected function post(string $key, $default = null)
    {
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
        if (stripos($contentType, 'application/json') !== false) {
            $raw = file_get_contents('php://input');
            $data = json_decode($raw, true) ?: [];
        } else {
            $data = $_POST;
        }
        if ($key === '') {
            return $data;
        }
        return $data[$key] ?? $default;
    }

    protected function get(string $key, $default = null)
    {
        if ($key === '') {
            return $_GET;
        }
        return $_GET[$key] ?? $default;
    }

    protected function getUser(): ?array
    {
        if (!$this->checkLogin() || !$this->db) {
            return null;
        }
        $prefix = $this->config['db']['prefix'];
        $stmt = $this->db->prepare("SELECT * FROM {$prefix}users WHERE id = ?");
        $stmt->execute([(int)$_SESSION['user_id']]);
        return $stmt->fetch() ?: null;
    }

    protected function getAdmin(): ?array
    {
        if (!$this->checkAdminLogin() || !$this->db) {
            return null;
        }
        $prefix = $this->config['db']['prefix'];
        $stmt = $this->db->prepare("SELECT * FROM {$prefix}admins WHERE id = ?");
        $stmt->execute([(int)$_SESSION['admin_id']]);
        return $stmt->fetch() ?: null;
    }

    protected function showError(string $message): string
    {
        return '<!DOCTYPE html><html><head><meta charset="utf-8"><title>错误</title></head><body style="font-family:sans-serif;background:#f5f5f5;margin:0;padding:50px"><div style="max-width:600px;margin:0 auto;background:#fff;padding:40px;border:1px solid #ddd;text-align:center"><h1 style="color:#e74c3c;font-size:24px;margin-bottom:20px">系统错误</h1><p style="color:#666;font-size:14px;line-height:1.6">' . htmlspecialchars($message) . '</p></div></body></html>';
    }

    protected function paginate(string $sql, array $params = [], int $pageSize = 10): array
    {
        $page = max(1, (int) $this->get('page', 1));
        $offset = ($page - 1) * $pageSize;

        $countSql = "SELECT COUNT(*) AS total FROM ({$sql}) AS __count";
        $total = 0;
        if ($this->db) {
            try {
                $stmt = $this->db->prepare($countSql);
                $stmt->execute($params);
                $row = $stmt->fetch();
                $total = (int) ($row['total'] ?? 0);
            } catch (\Throwable $e) {
                $total = 0;
            }
        }

        $sql .= " LIMIT {$offset}, {$pageSize}";
        $list = [];
        if ($this->db) {
            try {
                $stmt = $this->db->prepare($sql);
                $stmt->execute($params);
                $list = $stmt->fetchAll();
            } catch (\Throwable $e) {
                $list = [];
            }
        }

        return [
            'list' => $list,
            'total' => $total,
            'page' => $page,
            'pageSize' => $pageSize,
            'totalPages' => $total > 0 ? (int) ceil($total / $pageSize) : 0,
        ];
    }

    protected function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }

    protected function timeAgo(int $timestamp): string
    {
        $now = time();
        $diff = $now - $timestamp;
        if ($diff < 60) return '刚刚';
        if ($diff < 3600) return floor($diff / 60) . '分钟前';
        if ($diff < 86400) return floor($diff / 3600) . '小时前';
        if ($diff < 86400 * 30) return floor($diff / 86400) . '天前';
        return date('Y-m-d', $timestamp);
    }

    protected function formatTime(int $timestamp): string
    {
        return date('Y-m-d H:i:s', $timestamp);
    }
}
