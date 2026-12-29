const authPopup = document.getElementById('auth-popup');

if (authPopup) {
    const authTitle = document.getElementById('auth-popup-title');
    const authForms = authPopup.querySelectorAll('[data-auth-form]');
    const authSwitches = authPopup.querySelectorAll('[data-auth-switch]');
    const closeButton = authPopup.querySelector('.auth-popup-close');

    // Chọn biểu mẫu đăng nhập hoặc đăng ký trong cửa sổ.
    function showAuthForm(formName) {
        authTitle.textContent = formName === 'register' ? 'Đăng Ký tài khoản' : 'Đăng Nhập tài khoản';

        authForms.forEach(function (form) {
            form.hidden = form.dataset.authForm !== formName;
        });
    }

    // Mở cửa sổ khi bấm Đăng nhập hoặc Đăng ký trên menu.
    document.querySelectorAll('[data-auth-open]').forEach(function (link) {
        link.addEventListener('click', function (event) {
            event.preventDefault();
            showAuthForm(link.dataset.authOpen);
            authPopup.showModal();
        });
    });

    authSwitches.forEach(function (link) {
        link.addEventListener('click', function (event) {
            event.preventDefault();
            showAuthForm(link.dataset.authSwitch);
            if (!authPopup.open) {
                authPopup.showModal();
            }
        });
    });

    closeButton.addEventListener('click', function () {
        authPopup.close();
    });

    // Bấm vùng tối bên ngoài cửa sổ cũng đóng được.
    authPopup.addEventListener('click', function (event) {
        if (event.target === authPopup) {
            authPopup.close();
        }
    });

    showAuthForm('login');

    // Sau khi đăng ký, trang chủ mở sẵn biểu mẫu đăng nhập.
    const pageUrl = new URL(window.location.href);
    const requestedForm = pageUrl.searchParams.get('auth');
    if (requestedForm === 'login' || requestedForm === 'register') {
        showAuthForm(requestedForm);
        authPopup.showModal();
        pageUrl.searchParams.delete('auth');
        window.history.replaceState({}, '', pageUrl.pathname + pageUrl.search + pageUrl.hash);
    }
}
