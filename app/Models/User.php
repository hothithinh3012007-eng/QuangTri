<?php

class User
{
    public function findByLogin(string $loginValue): ?array
    {
        $statement = Database::connection()->prepare(
            'SELECT id, fullname, password_hash
             FROM users
             WHERE email = :email OR phone_number = :phone
             LIMIT 1'
        );
        $statement->execute([
            'email' => $loginValue,
            'phone' => $loginValue,
        ]);
        $user = $statement->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }

    public function create(string $fullname, ?string $email, ?string $phone, string $password): int
    {
        $db = Database::connection();
        $statement = $db->prepare(
            'INSERT INTO users (fullname, email, phone_number, password_hash) VALUES (:fullname, :email, :phone, :password_hash)'
        );
        $statement->execute([
            'fullname' => $fullname,
            'email' => $email,
            'phone' => $phone,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        return (int) $db->lastInsertId();
    }
}
