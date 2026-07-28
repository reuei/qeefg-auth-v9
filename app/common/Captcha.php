<?php

namespace app\common;

class Captcha
{
    public static function generate(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $width = 120;
        $height = 42;
        $image = imagecreatetruecolor($width, $height);

        $white = imagecolorallocate($image, 255, 255, 255);
        imagefill($image, 0, 0, $white);

        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $code = '';
        for ($i = 0; $i < 4; $i++) {
            $code .= $chars[random_int(0, strlen($chars) - 1)];
        }

        $_SESSION['captcha_code'] = $code;

        $noiseColor = imagecolorallocate($image, 180, 180, 180);
        for ($i = 0; $i < 30; $i++) {
            imagesetpixel($image, random_int(0, $width), random_int(0, $height), $noiseColor);
        }

        $lineColor = imagecolorallocate($image, 200, 200, 200);
        for ($i = 0; $i < 3; $i++) {
            imageline($image, random_int(0, $width), random_int(0, $height), random_int(0, $width), random_int(0, $height), $lineColor);
        }

        $x = 15;
        for ($i = 0; $i < strlen($code); $i++) {
            $y = random_int(8, 18);
            $charColor = imagecolorallocate($image, random_int(0, 100), random_int(0, 100), random_int(0, 100));
            imagestring($image, 5, $x, $y, $code[$i], $charColor);
            $x += 22;
        }

        header('Content-Type: image/png');
        header('Cache-Control: no-store, no-cache, must-revalidate');
        header('Pragma: no-cache');
        imagepng($image);
        imagedestroy($image);
        exit;
    }

    public static function verify(string $code): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['captcha_code'])) {
            return false;
        }

        $result = strcasecmp($code, $_SESSION['captcha_code']) === 0;
        unset($_SESSION['captcha_code']);
        return $result;
    }
}
