<div class="auth-container">
    <div class="auth-card">
        <div class="auth-icon">
            <svg width="32" height="32"><use href="#i-user"/></svg>
        </div>
        <h2 class="auth-title">登录</h2>
        <p class="auth-desc">欢迎回来，请登录您的账号</p>

        <form action="/user/dologin" method="post" data-ajax>
            <div class="form-group">
                <label class="form-label">用户名 / 邮箱</label>
                <input type="text" name="username" class="form-input" placeholder="请输入用户名或邮箱" required>
            </div>
            <div class="form-group">
                <label class="form-label">密码</label>
                <input type="password" name="password" class="form-input" placeholder="请输入密码" required>
            </div>
            <div class="form-group">
                <label class="form-label">验证码</label>
                <div class="captcha-row">
                    <input type="text" name="captcha" class="form-input captcha-input" placeholder="请输入验证码" required>
                    <img src="/captcha" class="captcha-img" alt="验证码" data-captcha-url="/captcha" title="点击刷新">
                </div>
            </div>
            <button type="submit" class="btn-primary btn btn-block" data-loading="登录中...">
                <span>登录</span>
            </button>
        </form>

        <div class="auth-footer">
            <span>还没有账号？</span>
            <a href="/register">立即注册</a>
        </div>
    </div>
</div>