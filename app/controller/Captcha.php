<?php
namespace app\controller;

class Captcha extends BaseController
{
    public function generate(): void
    {
        \app\common\Captcha::generate();
    }
}