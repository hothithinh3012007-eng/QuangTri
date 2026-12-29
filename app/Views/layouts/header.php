<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> - Du lịch Quảng Trị</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/layout.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/auth-popup.css')) ?>?v=<?= (int) filemtime(ROOT_PATH . '/public/css/auth-popup.css') ?>">
    <?php if ($activePage === 'home'): ?>
        <link rel="stylesheet" href="<?= e(asset('css/components.css')) ?>">
        <link rel="stylesheet" href="<?= e(asset('css/home.css')) ?>?v=3">
    <?php elseif ($activePage === 'locations'): ?>
        <link rel="stylesheet" href="<?= e(asset('css/components.css')) ?>">
        <link rel="stylesheet" href="<?= e(asset('css/locations.css')) ?>">
    <?php elseif ($activePage === 'tours'): ?>
        <link rel="stylesheet" href="<?= e(asset('css/components.css')) ?>">
        <link rel="stylesheet" href="<?= e(asset('css/tours.css')) ?>">
    <?php elseif ($activePage === 'auth'): ?>
        <link rel="stylesheet" href="<?= e(asset('css/auth.css')) ?>">
    <?php endif; ?>
</head>
<body>
    <header class="header home-header">
        <div class="container header-inner d-flex align-items-center gap-3">
            <a class="logo" href="<?= e(url('/')) ?>" aria-label="Quảng Trị Travel">
                <img src="<?= e(asset('images/images (1).jpg')) ?>" alt="Rừng lá phong Quảng Trị">
            </a>
            <form class="search-box d-flex flex-grow-1" action="<?= e(url('/')) ?>" method="get">
                <input type="search" name="q" value="<?= e($searchQuery) ?>" placeholder="Bạn muốn tìm kiếm gì?" aria-label="Tìm địa điểm">
                <button class="search-submit" type="submit" aria-label="Tìm kiếm">⌕</button>
            </form>
            <nav class="nav d-flex align-items-center gap-3 ms-auto">
                <a class="<?= $activePage === 'home' ? 'active' : '' ?>" href="<?= e(url('/')) ?>">Trang chủ</a>
                <a class="<?= $activePage === 'tours' ? 'active' : '' ?>" href="<?= e(url('/tours')) ?>">Tour</a>
                <a class="<?= $activePage === 'locations' ? 'active' : '' ?>" href="<?= e(url('/locations')) ?>">Địa điểm nổi bật</a>
                <?php if ($currentUser): ?>
                    <a class="<?= $activePage === 'account' ? 'active' : '' ?>" href="<?= e(url('/account')) ?>">Xin chào, <?= e($currentUser['fullname']) ?></a>
                <?php else: ?>
                    <a href="<?= e(url('/register')) ?>" data-auth-open="register">Đăng ký</a>
                    <a href="<?= e(url('/login')) ?>" data-auth-open="login">Đăng nhập</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <?php if (!$currentUser): ?>
        <dialog class="auth-popup" id="auth-popup" aria-labelledby="auth-popup-title">
            <button class="auth-popup-close" type="button" aria-label="Đóng cửa sổ">×</button>
            <p class="account-eyebrow">Quảng Trị Travel</p>
            <h2 id="auth-popup-title">Đăng nhập</h2>
            <?php if (!empty($flash) && $flash['type'] === 'success'): ?>
                <p class="auth-popup-success" role="status"><?= e($flash['message']) ?></p>
            <?php endif; ?>
            <?php if (!empty($authPopupState['error'])): ?>
                <p class="auth-popup-error" role="alert"><?= e($authPopupState['error']) ?></p>
            <?php endif; ?>

            <form class="site-form auth-popup-form" data-auth-form="login" action="<?= e(url('/login')) ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="next" value="/account">
                <label for="popup-login-name">Họ và tên
                    <input class="form-control form-control-sm bg-body-tertiary" id="popup-login-name" type="text" name="fullname" placeholder="Hồ Thị Thinh" autocomplete="name">
                </label>
                <label for="popup-login-value">Email
                    <input class="form-control form-control-sm bg-body-tertiary" id="popup-login-value" type="text" name="login_value" value="<?= e(($authPopupState['form'] ?? '') === 'login' ? ($authPopupState['formData']['email'] ?? $authPopupState['formData']['phone'] ?? '') : '') ?>" placeholder="Email hoặc số điện thoại" autocomplete="username" required>
                </label>
                <label for="popup-login-password">Mật khẩu
                    <input class="form-control form-control-sm bg-body-tertiary" id="popup-login-password" type="password" name="password" placeholder="Nhập mật khẩu" autocomplete="current-password" required>
                </label>
                <button class="btn btn-sm text-white auth-popup-submit" type="submit">Đăng nhập</button>
                <p class="auth-popup-switch">Bạn chưa có tài khoản? <a href="#auth-register" data-auth-switch="register">Đăng ký</a></p>
            </form>

            <form class="site-form auth-popup-form" data-auth-form="register" action="<?= e(url('/register')) ?>" method="post" hidden>
                <?= csrf_field() ?>
                <input type="hidden" name="next" value="/account">
                <label for="popup-register-name">Họ và tên
                    <input class="form-control form-control-sm bg-body-tertiary" id="popup-register-name" type="text" name="fullname" value="<?= e($authPopupState['formData']['fullname'] ?? '') ?>" placeholder="Họ và tên" autocomplete="name" required>
                </label>
                <label for="popup-register-email">Email
                    <input class="form-control form-control-sm bg-body-tertiary" id="popup-register-email" type="email" name="email" value="<?= e($authPopupState['formData']['email'] ?? '') ?>" placeholder="VD: ten@email.com" autocomplete="email" required>
                </label>
                <label for="popup-register-password">Mật khẩu
                    <input class="form-control form-control-sm bg-body-tertiary" id="popup-register-password" type="password" name="password" placeholder="Tối thiểu 8 ký tự" minlength="8" autocomplete="new-password" required>
                </label>
                <label for="popup-register-confirmation">Nhập lại mật khẩu
                    <input class="form-control form-control-sm bg-body-tertiary" id="popup-register-confirmation" type="password" name="password_confirmation" placeholder="Nhập lại mật khẩu" minlength="8" autocomplete="new-password" required>
                </label>
                <button class="btn btn-sm text-white auth-popup-submit" type="submit">Đăng ký</button>
                <p class="auth-popup-switch">Đã có tài khoản? <button type="button" data-auth-switch="login">Đăng nhập</button></p>
            </form>
        </dialog>
        <script src="<?= e(asset('js/auth-popup.js')) ?>?v=<?= (int) filemtime(ROOT_PATH . '/public/js/auth-popup.js') ?>" defer></script>
    <?php endif; ?>
