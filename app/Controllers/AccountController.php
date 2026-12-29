<?php

class AccountController
{
    public function index(): void
    {
        if (empty($_SESSION['user_id'])) {
            $_SESSION['after_login'] = '/account';
            header('Location: ' . url('/login'));
            exit;
        }

        render('account/index', [
            'title' => 'Tài khoản của tôi',
            'activePage' => 'account',
        ]);
    }
}
