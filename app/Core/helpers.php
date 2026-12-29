<?php

// Giúp chữ lấy từ database hiển thị an toàn trong HTML
function e($text)
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

// Tạo đường dẫn trong project
function url($path = '')
{
    return '/QuangTriTravel/' . ltrim($path, '/');
}

// Tạo đường dẫn đến CSS, JavaScript hoặc hình ảnh
function asset($path)
{
    return url('public/' . $path);
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf_token" value="' . e(csrf_token()) . '">';
}

function valid_csrf_token(): bool
{
    return isset($_SESSION['_csrf_token'], $_POST['_csrf_token'])
        && hash_equals($_SESSION['_csrf_token'], (string) $_POST['_csrf_token']);
}

function set_flash(string $type, string $message): void
{
    $_SESSION['_flash'] = ['type' => $type, 'message' => $message];
}

function take_flash(): ?array
{
    $flash = $_SESSION['_flash'] ?? null;
    unset($_SESSION['_flash']);

    return $flash;
}

// Mở layout, trang nội dung, rồi đóng layout
function render($view, $data = [])
{
    // Lấy dữ liệu Controller gửi qua
    $title = $data['title'] ?? 'Trang chủ';
    $activePage = $data['activePage'] ?? '';
    $searchQuery = $data['searchQuery'] ?? '';
    $slides = $data['slides'] ?? [];
    $featuredLocations = $data['featuredLocations'] ?? [];
    $featuredTours = $data['featuredTours'] ?? [];
    $tour = $data['tour'] ?? null;
    $departures = $data['departures'] ?? [];
    $itinerary = $data['itinerary'] ?? [];
    $tourFilters = $data['tourFilters'] ?? ['q' => '', 'location' => '', 'category' => ''];
    $tourFilterOptions = $data['tourFilterOptions'] ?? ['locations' => [], 'categories' => []];
    $formError = $data['formError'] ?? '';
    $formData = $data['formData'] ?? [];
    $currentUser = !empty($_SESSION['user_id'])
        ? ['id' => (int) $_SESSION['user_id'], 'fullname' => (string) ($_SESSION['fullname'] ?? '')]
        : null;
    $flash = take_flash();
    $authPopupState = $_SESSION['_auth_popup'] ?? [];
    unset($_SESSION['_auth_popup']);

    // Nạp các file giao diện
    require __DIR__ . '/../Views/layouts/header.php';
    require __DIR__ . '/../Views/' . $view . '.php';
    require __DIR__ . '/../Views/layouts/footer.php';
}
