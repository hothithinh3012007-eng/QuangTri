<?php
// Giá trị biểu form dùng lại sau khi có lỗi.
$fullname = $formData['fullname'] ?? '';
$email = $formData['email'] ?? '';
$phone = $formData['phone'] ?? '';
$nextPage = $formData['next'] ?? '/account';
$loginUrl = url('/login');

// Giữ trang cần quay lại khi chuyển từ đăng ký sang đăng nhập.
if ($nextPage !== '/account') {
    $loginUrl .= '?next=' . rawurlencode($nextPage);
}
?>

<main class="account-page auth-page">
    <section class="site-form-card auth-card" aria-labelledby="register-title">
        <h2 id="register-title">Đăng ký</h2>

        <?php if (!empty($formError)): ?>
            <p class="form-alert form-alert-error" role="alert"><?= e($formError) ?></p>
        <?php endif; ?>

        <form class="site-form" action="<?= e(url('/register')) ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="next" value="<?= e($nextPage) ?>">

            <label for="fullname">Họ và tên
                <input id="fullname" type="text" name="fullname" value="<?= e($fullname) ?>" autocomplete="name" required>
            </label>
            <p class="auth-contact-note">Chọn một trong hai cách liên hệ để đăng ký: email hoặc số điện thoại.</p>
            <label for="register-email">Email (để trống nếu dùng số điện thoại)
                <input id="register-email" type="email" name="email" value="<?= e($email) ?>" autocomplete="email">
            </label>
            <label for="phone">Số điện thoại (để trống nếu dùng email)
                <input id="phone" type="tel" name="phone" value="<?= e($phone) ?>" autocomplete="tel">
            </label>
            <label for="register-password">Mật khẩu
                <input id="register-password" type="password" name="password" minlength="8" autocomplete="new-password" required>
                <small>Dùng ít nhất 8 ký tự.</small>
            </label>
            <label for="password-confirmation">Nhập lại mật khẩu
                <input id="password-confirmation" type="password" name="password_confirmation" minlength="8" autocomplete="new-password" required>
            </label>
            <button type="submit">Tạo tài khoản</button>
        </form>

        <p class="form-footnote">Đã có tài khoản? <a href="<?= e($loginUrl) ?>">Đăng nhập</a></p>
    </section>
</main>
