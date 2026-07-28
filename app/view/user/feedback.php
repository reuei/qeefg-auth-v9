<div class="card" style="max-width: 600px;">
    <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
        <div class="feature-icon" style="margin-bottom: 0;">
            <svg width="24" height="24"><use href="#i-feedback"/></svg>
        </div>
        <h3 style="margin: 0; font-size: 16px;">意见反馈</h3>
    </div>
    <p style="color: var(--text-secondary); margin: 0 0 20px;">您的意见是我们前进的动力，感谢您的反馈！</p>

    <form action="/user/submitFeedback" method="post" data-ajax>
        <div class="form-group">
            <label class="form-label">反馈类型</label>
            <select name="type" class="form-select">
                <option value="suggestion">建议反馈</option>
                <option value="bug">Bug 报告</option>
                <option value="feature">功能请求</option>
                <option value="other">其他</option>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">反馈内容</label>
            <textarea name="content" class="form-textarea" placeholder="请详细描述您的反馈内容，包括遇到的问题或改进建议..." required style="min-height: 160px;"></textarea>
        </div>
        <button type="submit" class="btn-primary btn" data-loading="提交中...">
            <svg width="16" height="16"><use href="#i-check"/></svg>
            <span>提交反馈</span>
        </button>
    </form>
</div>