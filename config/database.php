<?php

define('DB_HOST', 'localhost');
define('DB_NAME', 'QuangTri_Tour');
define('DB_USER', 'root');
define('DB_PASS', '');

// Chứa phần tạo kết nối đến database
class Database
{
    // Gọi hàm này để lấy kết nối: Database::connection()
    public static function connection()
    {
        // Ghép địa chỉ MySQL, tên database và bảng mã tiếng Việt
        $dsn = 'mysql:host=' . DB_HOST
             . ';dbname=' . DB_NAME
             . ';charset=utf8mb4';

        // Tạo kết nối bằng tên đăng nhập và mật khẩu trong config/database.php
        return new PDO($dsn, DB_USER, DB_PASS);
    }
}
