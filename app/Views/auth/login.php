<?php
// Chuẩn bị giá trị mặc định để biểu mẫu vẫn chạy khi chưa có lỗi.
$loginValue = $formData['login_value'] ?? '';
$nextPage = $formData['next'] ?? '/account';
$registerUrl = url('/register');

// Giữ trang cần quay lại khi chuyển từ đăng nhập sang đăng ký.
if ($nextPage !== '/account') {
    $registerUrl .= '?next=' . rawurlencode($nextPage);
}
?>

<main class="account-page auth-page">


    <section class="site-form-card auth-card" aria-labelledby="login-title">
        <h2 id="login-title">Đăng nhập</h2>

        <?php if (!empty($formError)): ?>
            <p class="form-alert form-alert-error" role="alert"><?= e($formError) ?></p>
        <?php endif; ?>

        <form class="site-form" action="<?= e(url('/login')) ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="next" value="<?= e($nextPage) ?>">

            <label for="login-value">Email hoặc số điện thoại
                <input id="login-value" type="text" name="login_value" value="<?= e($loginValue) ?>" autocomplete="username" required>
            </label>
            <label for="login-password">Mật khẩu
                <input id="login-password" type="password" name="password" autocomplete="current-password" required>
            </label>
            <button type="submit">Đăng nhập</button>
        </form>

        <p class="form-footnote">Chưa có tài khoản? <a href="<?= e($registerUrl) ?>">Tạo tài khoản</a></p>
    </section>
</main>
