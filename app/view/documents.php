<section class="container" style="padding: 40px 20px;">
    <div style="max-width: 900px; margin: 0 auto;">
        <div class="card" style="margin-bottom: 24px;">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
                <div class="feature-icon" style="margin-bottom: 0;">
                    <svg width="24" height="24"><use href="#i-doc"/></svg>
                </div>
                <h2 style="margin: 0; font-size: 20px;">开发文档</h2>
            </div>
            <p style="color: var(--text-secondary); margin: 0;">欢迎使用 QEEFG 授权系统。本页面提供接入指引、API 参考和使用示例，帮助您快速集成授权验证功能。</p>
        </div>

        <div class="card" style="margin-bottom: 24px;">
            <h3 style="margin: 0 0 16px; font-size: 16px;">快速开始</h3>
            <div style="display: grid; gap: 16px;">
                <div style="padding: 16px; background: var(--bg-tertiary); border-left: 3px solid var(--primary);">
                    <strong>1. 注册账号</strong>
                    <p style="margin: 4px 0 0; color: var(--text-secondary);">点击右上角「注册」按钮创建您的账号</p>
                </div>
                <div style="padding: 16px; background: var(--bg-tertiary); border-left: 3px solid var(--primary);">
                    <strong>2. 购买产品</strong>
                    <p style="margin: 4px 0 0; color: var(--text-secondary);">登录后进入「产品中心」，选择所需产品完成购买</p>
                </div>
                <div style="padding: 16px; background: var(--bg-tertiary); border-left: 3px solid var(--primary);">
                    <strong>3. 获取授权</strong>
                    <p style="margin: 4px 0 0; color: var(--text-secondary);">购买成功后可在「我的产品」中查看和下载授权码</p>
                </div>
            </div>
        </div>

        <div class="card" style="margin-bottom: 24px;">
            <h3 style="margin: 0 0 16px; font-size: 16px;">API 接口</h3>

            <div style="margin-bottom: 20px;">
                <h4 style="margin: 0 0 8px; font-size: 14px;">验证授权码</h4>
                <div style="background: var(--bg-tertiary); padding: 12px 16px; font-family: monospace; font-size: 13px; border-radius: 4px;">
                    <span style="color: var(--success);">POST</span> /api/verify
                </div>
                <p style="color: var(--text-secondary); margin: 8px 0 4px; font-size: 13px;">请求参数：</p>
                <table class="table" style="margin: 0;">
                    <thead>
                        <tr><th>参数</th><th>类型</th><th>必填</th><th>说明</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>license_key</td><td>string</td><td>是</td><td>授权码</td></tr>
                        <tr><td>feature_code</td><td>string</td><td>是</td><td>特征码</td></tr>
                    </tbody>
                </table>
            </div>

            <div style="margin-bottom: 8px;">
                <h4 style="margin: 0 0 8px; font-size: 14px;">响应示例</h4>
                <div style="background: var(--bg-tertiary); padding: 12px 16px; font-family: monospace; font-size: 13px; border-radius: 4px; white-space: pre;">{
    "code": 1,
    "msg": "验证成功",
    "data": {
        "product": "示例产品",
        "expire": "2026-12-31"
    }
}</div>
            </div>
        </div>

        <div class="card">
            <h3 style="margin: 0 0 16px; font-size: 16px;">使用示例</h3>
            <p style="color: var(--text-secondary); margin: 0 0 12px; font-size: 13px;">PHP 示例代码：</p>
            <div style="background: var(--bg-tertiary); padding: 16px; font-family: monospace; font-size: 13px; border-radius: 4px; white-space: pre; overflow-x: auto;">$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://your-domain.com/api/verify');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    'license_key' => 'XXXX-XXXX-XXXX-XXXX',
    'feature_code' => $featureCode,
]));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
$result = json_decode($response, true);

if ($result['code'] === 1) {
    echo '授权验证通过';
} else {
    echo '授权已失效';
}</div>
        </div>
    </div>
</section>