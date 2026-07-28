<div class="auth-container">
    <div class="auth-card">
        <div class="auth-icon">
            <svg width="32" height="32"><use href="#i-user"/></svg>
        </div>
        <h2 class="auth-title">注册</h2>
        <p class="auth-desc">创建您的账号，开启精彩旅程</p>

        <form action="/user/doregister" method="post" data-ajax>
            <div class="form-group">
                <label class="form-label">用户名</label>
                <input type="text" name="username" class="form-input" placeholder="3-20位字符" required>
            </div>
            <div class="form-group">
                <label class="form-label">邮箱</label>
                <input type="email" name="email" class="form-input" placeholder="请输入邮箱地址" required>
            </div>
            <div class="form-group">
                <label class="form-label">密码</label>
                <input type="password" name="password" class="form-input" placeholder="至少6位" required>
            </div>
            <div class="form-group">
                <label class="form-label">确认密码</label>
                <input type="password" name="password2" class="form-input" placeholder="再次输入密码" required>
            </div>
            <div class="form-group">
                <label class="form-label">验证码</label>
                <div class="captcha-row">
                    <input type="text" name="captcha" class="form-input captcha-input" placeholder="请输入验证码" required>
                    <img src="/captcha" class="captcha-img" alt="验证码" data-captcha-url="/captcha" title="点击刷新">
                </div>
            </div>
            <button type="submit" class="btn-primary btn btn-block" data-loading="注册中...">
                <span>注册</span>
            </button>
        </form>

        <div class="auth-footer">
            <span>已有账号？</span>
            <a href="/login">立即登录</a>
        </div>
    </div>
</div>