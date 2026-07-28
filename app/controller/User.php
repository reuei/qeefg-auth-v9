<?php

namespace app\controller;

class User extends BaseController
{
    public function login(): string
    {
        if ($this->checkLogin()) {
            $this->redirect('/dashboard');
        }
        return $this->render('user/login', ['activeMenu' => 'login']);
    }

    public function register(): string
    {
        if ($this->checkLogin()) {
            $this->redirect('/dashboard');
        }
        return $this->render('user/register', ['activeMenu' => 'register']);
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        $this->setToast('已退出登录', 'info');
        $this->redirect('/login');
    }

    public function dologin(): void
    {
        $username = trim($this->post('username', ''));
        $password = $this->post('password', '');
        $captcha = $this->post('captcha', '');
        $captchaEnabled = $this->config['auth']['captcha_enable'] ?? true;

        if ($captchaEnabled && $captcha) {
            if (!\app\common\Captcha::verify($captcha)) {
                $this->error('验证码错误');
            }
        }

        if (empty($username) || empty($password)) {
            $this->error('请填写完整信息');
        }

        if (!$this->db) {
            $this->error('系统暂时不可用，请稍后重试');
        }

        $prefix = $this->config['db']['prefix'];
        $stmt = $this->db->prepare("SELECT * FROM {$prefix}users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            $this->error('账号或密码错误');
        }

        if ($user['status'] != 1) {
            $this->error('账号已被禁用');
        }

        $_SESSION['user_id'] = $user['id'];
        $this->setToast('登录成功', 'success');
        $this->success(null, '登录成功');
    }

    public function doregister(): void
    {
        $username = trim($this->post('username', ''));
        $email = trim($this->post('email', ''));
        $password = $this->post('password', '');
        $password2 = $this->post('password2', '');
        $captcha = $this->post('captcha', '');
        $captchaEnabled = $this->config['auth']['captcha_enable'] ?? true;

        if ($captchaEnabled && $captcha) {
            if (!\app\common\Captcha::verify($captcha)) {
                $this->error('验证码错误');
            }
        }

        if (empty($username) || empty($email) || empty($password)) {
            $this->error('请填写完整信息');
        }

        if (strlen($username) < 3 || strlen($username) > 20) {
            $this->error('用户名长度需在3-20位之间');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('邮箱格式不正确');
        }

        if (strlen($password) < 6) {
            $this->error('密码至少6位');
        }

        if ($password !== $password2) {
            $this->error('两次密码不一致');
        }

        if (!$this->db) {
            $this->error('系统暂时不可用');
        }

        $prefix = $this->config['db']['prefix'];
        $stmt = $this->db->prepare("SELECT id FROM {$prefix}users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            $this->error('用户名或邮箱已被注册');
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $ip = \app\common\Helper::getClientIp();

        $stmt = $this->db->prepare("INSERT INTO {$prefix}users (username, email, password, balance, status, reg_ip, created_at) VALUES (?, ?, ?, 0, 1, ?, ?)");
        $stmt->execute([$username, $email, $hash, $ip, time()]);

        $this->setToast('注册成功，请登录', 'success');
        $this->success(['redirect' => '/login'], '注册成功');
    }

    public function dashboard(): string
    {
        $this->requireLogin();
        $user = $this->getUser();
        $stats = [
            'balance' => $user['balance'] ?? '0.00',
            'products_count' => 0,
            'orders_count' => 0,
        ];
        if ($this->db) {
            $prefix = $this->config['db']['prefix'];
            $stmt = $this->db->prepare("SELECT COUNT(*) AS c FROM {$prefix}orders WHERE user_id = ?");
            $stmt->execute([$user['id']]);
            $stats['orders_count'] = (int) ($stmt->fetch()['c'] ?? 0);

            $stmt = $this->db->prepare("SELECT COUNT(*) AS c FROM {$prefix}orders WHERE user_id = ? AND status = 2");
            $stmt->execute([$user['id']]);
            $stats['products_count'] = (int) ($stmt->fetch()['c'] ?? 0);
        }

        return $this->renderUser('user/dashboard', [
            'activeMenu' => 'dashboard',
            'pageTitle' => '控制台',
            'pageSubtitle' => '欢迎回来',
            'stats' => $stats,
        ]);
    }

    public function workplace(): string
    {
        $this->requireLogin();
        $user = $this->getUser();
        $stats = [
            'balance' => $user['balance'] ?? '0.00',
            'products_count' => 0,
            'orders_count' => 0,
        ];
        if ($this->db) {
            $prefix = $this->config['db']['prefix'];
            $stmt = $this->db->prepare("SELECT COUNT(*) AS c FROM {$prefix}orders WHERE user_id = ?");
            $stmt->execute([$user['id']]);
            $stats['orders_count'] = (int) ($stmt->fetch()['c'] ?? 0);

            $stmt = $this->db->prepare("SELECT COUNT(*) AS c FROM {$prefix}orders WHERE user_id = ? AND status = 2");
            $stmt->execute([$user['id']]);
            $stats['products_count'] = (int) ($stmt->fetch()['c'] ?? 0);
        }

        return $this->renderUser('user/dashboard', [
            'activeMenu' => 'workplace',
            'subMenu' => 'workplace-index',
            'pageTitle' => '工作台',
            'pageSubtitle' => '快速概览',
            'stats' => $stats,
        ]);
    }

    public function products(): string
    {
        $this->requireLogin();
        $products = [];
        if ($this->db) {
            $prefix = $this->config['db']['prefix'];
            $stmt = $this->db->query("SELECT * FROM {$prefix}products WHERE status = 1 ORDER BY id DESC");
            $products = $stmt->fetchAll();
        }
        return $this->renderUser('user/products', [
            'activeMenu' => 'products',
            'subMenu' => 'buy-products',
            'pageTitle' => '购买产品',
            'pageSubtitle' => '浏览并购买产品',
            'products' => $products,
        ]);
    }

    public function myProducts(): string
    {
        $this->requireLogin();
        $user = $this->getUser();
        $orders = [];
        if ($this->db) {
            $prefix = $this->config['db']['prefix'];
            $stmt = $this->db->prepare("SELECT o.*, p.name AS product_name, p.download_file FROM {$prefix}orders o LEFT JOIN {$prefix}products p ON o.product_id = p.id WHERE o.user_id = ? AND o.status = 2 ORDER BY o.id DESC");
            $stmt->execute([$user['id']]);
            $orders = $stmt->fetchAll();
        }
        return $this->renderUser('user/my-products', [
            'activeMenu' => 'products',
            'subMenu' => 'my-products',
            'pageTitle' => '我的产品',
            'pageSubtitle' => '已购买的产品',
            'orders' => $orders,
        ]);
    }

    public function balance(): string
    {
        $this->requireLogin();
        $user = $this->getUser();
        $logs = [];
        if ($this->db) {
            $prefix = $this->config['db']['prefix'];
            $stmt = $this->db->prepare("SELECT * FROM {$prefix}balance_logs WHERE user_id = ? ORDER BY id DESC LIMIT 50");
            $stmt->execute([$user['id']]);
            $logs = $stmt->fetchAll();
        }
        return $this->renderUser('user/balance', [
            'activeMenu' => 'finance',
            'subMenu' => 'balance',
            'pageTitle' => '余额管理',
            'pageSubtitle' => '查看余额明细',
            'logs' => $logs,
        ]);
    }

    public function settings(): string
    {
        $this->requireLogin();
        return $this->renderUser('user/settings', [
            'activeMenu' => 'user-settings',
            'pageTitle' => '账户设置',
            'pageSubtitle' => '管理账户信息',
        ]);
    }

    public function feedback(): string
    {
        $this->requireLogin();
        return $this->renderUser('user/feedback', [
            'activeMenu' => 'logs',
            'pageTitle' => '意见反馈',
            'pageSubtitle' => '告诉我们您的想法',
        ]);
    }

    public function buyProduct(): void
    {
        $this->requireLogin();
        $productId = (int) $this->post('product_id', 0);
        $user = $this->getUser();

        if ($productId <= 0) {
            $this->error('产品不存在');
        }

        if (!$this->db) {
            $this->error('系统暂时不可用');
        }

        $prefix = $this->config['db']['prefix'];
        $stmt = $this->db->prepare("SELECT * FROM {$prefix}products WHERE id = ? AND status = 1");
        $stmt->execute([$productId]);
        $product = $stmt->fetch();

        if (!$product) {
            $this->error('产品不存在或已下架');
        }

        $price = (float) $product['price'];
        $balance = (float) $user['balance'];

        if ($balance < $price) {
            $this->error('余额不足，请先充值');
        }

        try {
            $this->db->beginTransaction();

            $orderNo = \app\common\Helper::generateOrderNo();
            $featureCode = \app\common\Helper::generateFeatureCode(16);
            $now = time();
            $ip = \app\common\Helper::getClientIp();

            $stmt = $this->db->prepare("INSERT INTO {$prefix}orders (order_no, user_id, product_id, price, status, created_at) VALUES (?, ?, ?, ?, 2, ?)");
            $stmt->execute([$orderNo, $user['id'], $productId, $price, $now]);

            $stmt = $this->db->prepare("INSERT INTO {$prefix}licenses (user_id, product_id, license_key, feature_code, status, created_at) VALUES (?, ?, ?, ?, 1, ?)");
            $stmt->execute([$user['id'], $productId, \app\common\Helper::generateLicenseKey(), $featureCode, $now]);

            $stmt = $this->db->prepare("UPDATE {$prefix}users SET balance = balance - ? WHERE id = ?");
            $stmt->execute([$price, $user['id']]);

            $stmt = $this->db->prepare("INSERT INTO {$prefix}balance_logs (user_id, type, amount, balance, remark, created_at) VALUES (?, 'buy', ?, ?, ?, ?)");
            $stmt->execute([$user['id'], -$price, $balance - $price, "购买产品：" . $product['name'], $now]);

            $this->db->commit();
            $this->setToast('购买成功', 'success');
            $this->success(['redirect' => '/user/my-products'], '购买成功');
        } catch (\Throwable $e) {
            $this->db->rollBack();
            $this->error('购买失败：' . $e->getMessage());
        }
    }

    public function download(): void
    {
        $this->requireLogin();
        $orderId = (int) $this->get('id', 0);
        if ($orderId <= 0) {
            $this->redirect('/user/my-products');
        }

        $user = $this->getUser();
        if (!$this->db) {
            $this->error('系统错误');
        }

        $prefix = $this->config['db']['prefix'];
        $stmt = $this->db->prepare("SELECT o.*, p.name AS product_name, p.download_file FROM {$prefix}orders o LEFT JOIN {$prefix}products p ON o.product_id = p.id WHERE o.id = ? AND o.user_id = ?");
        $stmt->execute([$orderId, $user['id']]);
        $order = $stmt->fetch();

        if (!$order || empty($order['download_file'])) {
            $this->setToast('下载文件不存在', 'warning');
            $this->redirect('/user/my-products');
        }

        $filePath = ROOT_PATH . 'uploads/products/' . $order['download_file'];
        if (!file_exists($filePath)) {
            $this->setToast('文件不存在', 'warning');
            $this->redirect('/user/my-products');
        }

        $filename = $order['product_name'] . '_' . $orderId . '.zip';
        header('Content-Type: application/zip');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . filesize($filePath));
        readfile($filePath);
        exit;
    }

    public function updateSettings(): void
    {
        $this->requireLogin();
        $email = trim($this->post('email', ''));
        $nickname = trim($this->post('nickname', ''));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('邮箱格式不正确');
        }

        if (!$this->db) {
            $this->error('系统错误');
        }

        $user = $this->getUser();
        $prefix = $this->config['db']['prefix'];

        $stmt = $this->db->prepare("UPDATE {$prefix}users SET email = ?, nickname = ? WHERE id = ?");
        $stmt->execute([$email, $nickname, $user['id']]);

        $this->setToast('设置已更新', 'success');
        $this->success(null, '更新成功');
    }

    public function submitFeedback(): void
    {
        $this->requireLogin();
        $content = trim($this->post('content', ''));
        $type = trim($this->post('type', 'suggestion'));

        if (empty($content)) {
            $this->error('请输入反馈内容');
        }

        if (!$this->db) {
            $this->error('系统错误');
        }

        $user = $this->getUser();
        $prefix = $this->config['db']['prefix'];

        $stmt = $this->db->prepare("INSERT INTO {$prefix}feedback (user_id, type, content, status, created_at) VALUES (?, ?, ?, 0, ?)");
        $stmt->execute([$user['id'], $type, $content, time()]);

        $this->setToast('反馈已提交，感谢您的建议', 'success');
        $this->success(null, '提交成功');
    }
}
