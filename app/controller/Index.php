<?php

namespace app\controller;

class Index extends BaseController
{
    public function index(): string
    {
        $products = [];
        if ($this->db) {
            $prefix = $this->config['db']['prefix'];
            $stmt = $this->db->query("SELECT * FROM {$prefix}products WHERE status = 1 ORDER BY id DESC LIMIT 8");
            $products = $stmt->fetchAll();
        }

        return $this->render('index', [
            'products' => $products,
        ]);
    }

    public function licenseQuery(): string
    {
        $license = null;
        $key = trim($this->get('key', ''));
        if ($key && $this->db) {
            $prefix = $this->config['db']['prefix'];
            $stmt = $this->db->prepare("SELECT l.*, p.name AS product_name FROM {$prefix}licenses l LEFT JOIN {$prefix}products p ON l.product_id = p.id WHERE l.license_key = ?");
            $stmt->execute([$key]);
            $license = $stmt->fetch();
            if (!$license) {
                $this->setToast('未找到该授权码信息', 'warning');
            }
        }
        return $this->render('license-query', ['license' => $license, 'queryKey' => $key]);
    }

    public function documents(): string
    {
        return $this->render('documents');
    }

    public function switchLang(): void
    {
        $to = $this->get('to', 'zh');
        $to = in_array($to, ['zh', 'en']) ? $to : 'zh';
        setcookie('lang', $to, time() + 86400 * 365, '/');
        $this->setToast($to === 'en' ? 'Switched to English' : '已切换为中文', 'success');
        $back = $_SERVER['HTTP_REFERER'] ?? '/';
        $this->redirect($back);
    }
}
