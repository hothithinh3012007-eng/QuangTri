<?php

class AuthController
{
    public function registerForm(): void
    {
        // Nếu đã đăng nhập thì chuyển đến trang tài khoản
        if (!empty($_SESSION['user_id'])) {
            header('Location: ' . url('/account'));
            exit;
        }

        // Lưu trang cần quay lại sau khi đăng nhập
        $nextPage = $_GET['next'] ?? '/account';
        $nextPage = $this->safeNext((string) $nextPage);
        $_SESSION['after_login'] = $nextPage;

        render('auth/register', [
            'title' => 'Tạo tài khoản',
            'activePage' => 'auth',
            'formData' => ['next' => $nextPage],
        ]);
    }

    public function register(): void
    {
        // Kiểm tra biểu mẫu có gửi kèm mã bảo vệ hợp lệ không
        if (!valid_csrf_token()) {
            $_SESSION['_auth_popup'] = [
                'form' => 'register',
                'error' => 'Phiên gửi biểu mẫu đã hết hạn. Vui lòng thử lại.',
            ];
            header('Location: ' . url('/?auth=register'));
            exit;
        }

        // Lấy dữ liệu người dùng nhập trong biểu mẫu
        $fullname = trim((string) ($_POST['fullname'] ?? ''));
        $emailInput = strtolower(trim((string) ($_POST['email'] ?? '')));
        $phoneInput = trim((string) ($_POST['phone'] ?? ''));
        $email = $emailInput === '' ? null : $emailInput;
        $phone = $phoneInput === '' ? null : $phoneInput;
        $password = (string) ($_POST['password'] ?? '');
        $passwordConfirmation = (string) ($_POST['password_confirmation'] ?? '');
        $nextPage = $_POST['next'] ?? '/account';
        $nextPage = $this->safeNext((string) $nextPage);

        // Lưu lại dữ liệu để điền lại vào biểu mẫu nếu có lỗi
        $formData = [
            'fullname' => $fullname,
            'email' => $emailInput,
            'phone' => $phoneInput,
            'next' => $nextPage,
        ];

        // Kiểm tra dữ liệu trước khi tạo tài khoản
        $popupForm = 'register';
        $errorMessage = '';
        if ($fullname === '') {
            $errorMessage = 'Vui lòng nhập họ tên.';
        } elseif (($email === null && $phone === null) || ($email !== null && $phone !== null)) {
            $errorMessage = 'Vui lòng nhập email hoặc số điện thoại, chỉ chọn một.';
        } elseif ($email !== null && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errorMessage = 'Vui lòng nhập địa chỉ email hợp lệ.';
        } elseif (strlen($password) < 8) {
            $errorMessage = 'Mật khẩu cần có ít nhất 8 ký tự.';
        } elseif ($password !== $passwordConfirmation) {
            $errorMessage = 'Mật khẩu nhập lại chưa khớp.';
        }

        // Chỉ tạo tài khoản khi dữ liệu hợp lệ
        if ($errorMessage === '') {
            try {
                $userModel = new User();
                $userId = $userModel->create($fullname, $email, $phone, $password);

                session_regenerate_id(true);
                $_SESSION['user_id'] = $userId;
                $_SESSION['fullname'] = $fullname;
                unset($_SESSION['after_login']);

                header('Location: ' . url('/'));
                exit;
            } catch (PDOException $databaseError) {
                if ($databaseError->getCode() === '23000') {
                    $errorMessage = 'Thông tin này đã được đăng ký. Vui lòng đăng nhập bằng email hoặc số điện thoại đó.';
                    $popupForm = 'login';
                } else {
                    throw $databaseError;
                }
            }
        }

        // Quay lại trang chủ và mở lại popup đăng ký cùng dữ liệu đã nhập.
        $_SESSION['_auth_popup'] = [
            'form' => $popupForm,
            'error' => $errorMessage,
            'formData' => $formData,
        ];
        header('Location: ' . url('/?auth=' . $popupForm));
        exit;
    }

    public function loginForm(): void
    {
        // Lưu trang cần quay lại sau khi đăng nhập
        $nextPage = $_GET['next'] ?? '/account';
        $nextPage = $this->safeNext((string) $nextPage);
        $_SESSION['after_login'] = $nextPage;

        render('auth/login', [
            'title' => 'Đăng nhập',
            'activePage' => 'auth',
            'formData' => ['next' => $nextPage],
        ]);
    }

    public function login(): void
    {
        // Kiểm tra biểu mẫu có gửi kèm mã bảo vệ hợp lệ không
        if (!valid_csrf_token()) {
            http_response_code(419);
            render('auth/login', [
                'title' => 'Đăng nhập',
                'activePage' => 'auth',
                'formError' => 'Phiên gửi biểu mẫu đã hết hạn. Vui lòng tải lại trang.',
            ]);
            return;
        }

        // Lấy thông tin đăng nhập và mật khẩu từ biểu mẫu
        $loginValue = trim((string) ($_POST['login_value'] ?? ''));
        if (strpos($loginValue, '@') !== false) {
            $loginValue = strtolower($loginValue);
        }
        $password = (string) ($_POST['password'] ?? '');
        $nextPage = $_POST['next'] ?? ($_SESSION['after_login'] ?? '/account');
        $nextPage = $this->safeNext((string) $nextPage);

        // Tìm tài khoản bằng email hoặc số điện thoại
        $userModel = new User();
        $user = $userModel->findByLogin($loginValue);

        // Báo lỗi nếu không tìm thấy tài khoản hoặc mật khẩu không đúng
        if (!$user || !password_verify($password, $user['password_hash'])) {
            render('auth/login', [
                'title' => 'Đăng nhập',
                'activePage' => 'auth',
                'formError' => 'Email/số điện thoại hoặc mật khẩu chưa chính xác.',
                'formData' => [
                    'login_value' => $loginValue,
                    'next' => $nextPage,
                ],
            ]);
            return;
        }

        // Tạo mã phiên mới và lưu thông tin người dùng đã đăng nhập
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['fullname'] = $user['fullname'];
        unset($_SESSION['after_login']);

        header('Location: ' . url($nextPage));
        exit;
    }

    private function safeNext(string $nextPage): string
    {
        // Chỉ cho phép chuyển đến đường dẫn nội bộ để tránh chuyển trang ra ngoài
        if ($nextPage === '' || $nextPage[0] !== '/' || substr($nextPage, 0, 2) === '//') {
            return '/account';
        }

        return $nextPage;
    }
}
