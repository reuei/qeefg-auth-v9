<?php

namespace app\controller;

class Admin extends BaseController
{
    public function login(): string
    {
        if ($this->checkAdminLogin()) {
            $this->redirect('/admin/dashboard');
        }
        return $this->render('admin/login', ['activeMenu' => 'admin-login']);
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        $this->setToast('已退出后台', 'info');
        $this->redirect('/admin/login');
    }

    public function dologin(): void
    {
        $username = trim($this->post('username', ''));
        $password = $this->post('password', '');
        $captcha = $this->post('captcha', '');

        if (empty($username) || empty($password)) {
            $this->error('请填写完整信息');
        }

        if (!$this->db) {
            $this->error('系统暂时不可用');
        }

        $prefix = $this->config['db']['prefix'];
        $stmt = $this->db->prepare("SELECT * FROM {$prefix}admins WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if (!$admin || !password_verify($password, $admin['password'])) {
            $this->error('账号或密码错误');
        }

        if ($admin['status'] != 1) {
            $this->error('账号已被禁用');
        }

        $_SESSION['admin_id'] = $admin['id'];
        $this->success(null, '登录成功');
    }

    public function dashboard(): string
    {
        $this->requireAdminLogin();
        $stats = [
            'users' => 0,
            'products' => 0,
            'orders' => 0,
            'licenses' => 0,
        ];
        if ($this->db) {
            $prefix = $this->config['db']['prefix'];
            $tables = ['users', 'products', 'orders', 'licenses'];
            foreach ($tables as $t) {
                $stmt = $this->db->query("SELECT COUNT(*) AS c FROM {$prefix}{$t}");
                $stats[$t] = (int) ($stmt->fetch()['c'] ?? 0);
            }
        }
        return $this->renderAdmin('admin/dashboard', [
            'activeMenu' => 'admin-dashboard',
            'pageTitle' => '仪表盘',
            'stats' => $stats,
        ]);
    }

    public function users(): string
    {
        $this->requireAdminLogin();
        $users = [];
        $pagination = ['list' => [], 'totalPages' => 0, 'page' => 1];
        if ($this->db) {
            $prefix = $this->config['db']['prefix'];
            $pagination = $this->paginate("SELECT * FROM {$prefix}users ORDER BY id DESC", [], 15);
        }
        return $this->renderAdmin('admin/users', [
            'activeMenu' => 'admin-users',
            'pageTitle' => '用户管理',
            'users' => $pagination['list'],
            'pagination' => $pagination,
        ]);
    }

    public function products(): string
    {
        $this->requireAdminLogin();
        $products = [];
        if ($this->db) {
            $prefix = $this->config['db']['prefix'];
            $stmt = $this->db->query("SELECT * FROM {$prefix}products ORDER BY id DESC");
            $products = $stmt->fetchAll();
        }
        return $this->renderAdmin('admin/products', [
            'activeMenu' => 'admin-products',
            'pageTitle' => '产品管理',
            'products' => $products,
        ]);
    }

    public function licenses(): string
    {
        $this->requireAdminLogin();
        $licenses = [];
        $pagination = ['list' => [], 'totalPages' => 0, 'page' => 1];
        if ($this->db) {
            $prefix = $this->config['db']['prefix'];
            $pagination = $this->paginate("SELECT l.*, u.username, p.name AS product_name FROM {$prefix}licenses l LEFT JOIN {$prefix}users u ON l.user_id = u.id LEFT JOIN {$prefix}products p ON l.product_id = p.id ORDER BY l.id DESC", [], 20);
        }
        return $this->renderAdmin('admin/licenses', [
            'activeMenu' => 'admin-licenses',
            'pageTitle' => '授权管理',
            'licenses' => $pagination['list'],
            'pagination' => $pagination,
        ]);
    }

    public function orders(): string
    {
        $this->requireAdminLogin();
        $orders = [];
        $pagination = ['list' => [], 'totalPages' => 0, 'page' => 1];
        if ($this->db) {
            $prefix = $this->config['db']['prefix'];
            $pagination = $this->paginate("SELECT o.*, u.username, p.name AS product_name FROM {$prefix}orders o LEFT JOIN {$prefix}users u ON o.user_id = u.id LEFT JOIN {$prefix}products p ON o.product_id = p.id ORDER BY o.id DESC", [], 20);
        }
        return $this->renderAdmin('admin/orders', [
            'activeMenu' => 'admin-orders',
            'pageTitle' => '订单管理',
            'orders' => $pagination['list'],
            'pagination' => $pagination,
        ]);
    }

    public function settings(): string
    {
        $this->requireAdminLogin();
        $settings = $this->getSiteSettings();
        return $this->renderAdmin('admin/settings', [
            'activeMenu' => 'admin-settings',
            'pageTitle' => '系统设置',
            'settings' => $settings,
        ]);
    }

    public function addProduct(): void
    {
        $this->requireAdminLogin();
        $name = trim($this->post('name', ''));
        $price = (float) $this->post('price', 0);
        $desc = trim($this->post('description', ''));

        if (empty($name)) {
            $this->error('请输入产品名称');
        }

        if (!$this->db) {
            $this->error('系统错误');
        }

        $prefix = $this->config['db']['prefix'];
        $stmt = $this->db->prepare("INSERT INTO {$prefix}products (name, price, description, status, created_at) VALUES (?, ?, ?, 1, ?)");
        $stmt->execute([$name, $price, $desc, time()]);

        $this->success(null, '添加成功');
    }

    public function editProduct(): void
    {
        $this->requireAdminLogin();
        $id = (int) $this->post('id', 0);
        $name = trim($this->post('name', ''));
        $price = (float) $this->post('price', 0);
        $desc = trim($this->post('description', ''));
        $status = (int) $this->post('status', 1);

        if ($id <= 0 || empty($name)) {
            $this->error('参数错误');
        }

        if (!$this->db) {
            $this->error('系统错误');
        }

        $prefix = $this->config['db']['prefix'];
        $stmt = $this->db->prepare("UPDATE {$prefix}products SET name = ?, price = ?, description = ?, status = ? WHERE id = ?");
        $stmt->execute([$name, $price, $desc, $status, $id]);

        $this->success(null, '更新成功');
    }

    public function deleteProduct(): void
    {
        $this->requireAdminLogin();
        $id = (int) $this->post('id', 0);

        if ($id <= 0) {
            $this->error('参数错误');
        }

        if (!$this->db) {
            $this->error('系统错误');
        }

        $prefix = $this->config['db']['prefix'];
        $stmt = $this->db->prepare("DELETE FROM {$prefix}products WHERE id = ?");
        $stmt->execute([$id]);

        $this->success(null, '删除成功');
    }

    public function uploadProductFile(): void
    {
        $this->requireAdminLogin();
        $id = (int) $this->post('id', 0);

        if ($id <= 0) {
            $this->error('参数错误');
        }

        if (empty($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            $this->error('上传失败');
        }

        $uploadDir = ROOT_PATH . 'uploads/products/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $originalName = $_FILES['file']['name'];
        $ext = pathinfo($originalName, PATHINFO_EXTENSION);
        $filename = 'product_' . $id . '_' . time() . '.' . $ext;
        $targetPath = $uploadDir . $filename;

        if (!move_uploaded_file($_FILES['file']['tmp_name'], $targetPath)) {
            $this->error('保存失败');
        }

        $prefix = $this->config['db']['prefix'];
        $stmt = $this->db->prepare("UPDATE {$prefix}products SET download_file = ? WHERE id = ?");
        $stmt->execute([$filename, $id]);

        $this->success(null, '上传成功');
    }

    public function deleteProductFile(): void
    {
        $this->requireAdminLogin();
        $id = (int) $this->post('id', 0);

        if ($id <= 0) {
            $this->error('参数错误');
        }

        $prefix = $this->config['db']['prefix'];
        $stmt = $this->db->prepare("SELECT download_file FROM {$prefix}products WHERE id = ?");
        $stmt->execute([$id]);
        $product = $stmt->fetch();

        if ($product && !empty($product['download_file'])) {
            $filePath = ROOT_PATH . 'uploads/products/' . $product['download_file'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        $stmt = $this->db->prepare("UPDATE {$prefix}products SET download_file = NULL WHERE id = ?");
        $stmt->execute([$id]);

        $this->success(null, '删除成功');
    }

    public function createFeatureCode(): void
    {
        $this->requireAdminLogin();
        $productId = (int) $this->post('product_id', 0);
        $userId = (int) $this->post('user_id', 0);

        if ($productId <= 0) {
            $this->error('请选择产品');
        }

        $code = \app\common\Helper::generateFeatureCode(16);
        $key = \app\common\Helper::generateLicenseKey();
        $now = time();

        $prefix = $this->config['db']['prefix'];
        $stmt = $this->db->prepare("INSERT INTO {$prefix}licenses (user_id, product_id, license_key, feature_code, status, created_at) VALUES (?, ?, ?, ?, 1, ?)");
        $stmt->execute([$userId ?: null, $productId, $key, $code, $now]);

        $this->success(['license_key' => $key, 'feature_code' => $code], '生成成功');
    }

    public function updateFeatureCodeStatus(): void
    {
        $this->requireAdminLogin();
        $id = (int) $this->post('id', 0);
        $status = (int) $this->post('status', 1);

        if ($id <= 0) {
            $this->error('参数错误');
        }

        $prefix = $this->config['db']['prefix'];
        $stmt = $this->db->prepare("UPDATE {$prefix}licenses SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);

        $this->success(null, '更新成功');
    }

    public function saveSettings(): void
    {
        $this->requireAdminLogin();
        $settings = $this->post('settings', []);

        if (!is_array($settings)) {
            $this->error('参数错误');
        }

        $prefix = $this->config['db']['prefix'];
        foreach ($settings as $key => $value) {
            $key = trim($key);
            if (empty($key)) continue;

            $stmt = $this->db->prepare("SELECT id FROM {$prefix}settings WHERE setting_key = ?");
            $stmt->execute([$key]);
            if ($stmt->fetch()) {
                $stmt = $this->db->prepare("UPDATE {$prefix}settings SET setting_value = ? WHERE setting_key = ?");
                $stmt->execute([$value, $key]);
            } else {
                $stmt = $this->db->prepare("INSERT INTO {$prefix}settings (setting_key, setting_value) VALUES (?, ?)");
                $stmt->execute([$key, $value]);
            }
        }

        $this->success(null, '保存成功');
    }
}
