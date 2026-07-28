<?php

namespace app\common;

class Helper
{
    public static function generateFeatureCode(int $length = 16): string
    {
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
        $code = '';
        for ($i = 0; $i < $length; $i++) {
            $code .= $chars[random_int(0, strlen($chars) - 1)];
        }
        return $code;
    }

    public static function generateLicenseKey(): string
    {
        $segments = 4;
        $segmentLength = 4;
        $key = '';
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        for ($s = 0; $s < $segments; $s++) {
            for ($i = 0; $i < $segmentLength; $i++) {
                $key .= $chars[random_int(0, strlen($chars) - 1)];
            }
            if ($s < $segments - 1) {
                $key .= '-';
            }
        }
        return $key;
    }

    public static function generateOrderNo(): string
    {
        return date('YmdHis') . str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
    }

    public static function money($amount): string
    {
        return number_format((float) $amount, 2, '.', '');
    }

    public static function getClientIp(): string
    {
        if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
            $ip = trim($ips[0]);
        } elseif (!empty($_SERVER['HTTP_X_REAL_IP'])) {
            $ip = $_SERVER['HTTP_X_REAL_IP'];
        } else {
            $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        }
        return filter_var($ip, FILTER_VALIDATE_IP) ?: '127.0.0.1';
    }
}
