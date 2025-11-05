<?php
require_once __DIR__ . '/../config/db.php';

function find_user_by_username(string $username): ?array {
    $stmt = db()->prepare('SELECT * FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    return $user ?: null;
}

function create_user(array $data): int {
    $stmt = db()->prepare('INSERT INTO users (username, password_hash, role, firstname, lastname, email, phone, dob, photo_path, created_at) VALUES (?,?,?,?,?,?,?,?,?,NOW())');
    $stmt->execute([
        $data['username'],
        password_hash($data['password'], PASSWORD_DEFAULT),
        $data['role'] ?? 'student',
        $data['firstname'],
        $data['lastname'],
        $data['email'],
        $data['phone'],
        $data['dob'],
        $data['photo_path'] ?? null,
    ]);
    return (int)db()->lastInsertId();
}

function update_user_password(int $userId, string $newPassword): void {
    $hash = password_hash($newPassword, PASSWORD_DEFAULT);
    $stmt = db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
    $stmt->execute([$hash, $userId]);
}
