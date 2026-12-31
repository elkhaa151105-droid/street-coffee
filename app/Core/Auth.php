<?php
// app/Core/Auth.php

namespace App\Core;

class Auth
{
    public static function login(array $user): void
    {
        Session::start();
        Session::regenerate();
        Session::set('user', [
            'id' => (int)$user['id'],
            'username' => $user['username'],
            'name' => $user['name'],
            'role' => $user['role'],
        ]);
    }

    public static function logout(): void
    {
        Session::start();
        Session::remove('user');
        Session::destroy();
    }

    public static function check(): bool
    {
        $sessionUser = Session::get('user');
        if (!$sessionUser || empty($sessionUser['id'])) {
            return false;
        }

        try {
            $db = Database::getConnection();
            $stmt = $db->prepare("SELECT `id`, `username`, `name`, `role`, `is_active` FROM `users` WHERE `id` = :id LIMIT 1");
            $stmt->execute(['id' => (int)$sessionUser['id']]);
            $dbUser = $stmt->fetch();

            if (!$dbUser || (int)$dbUser['is_active'] !== 1) {
                self::logout();
                return false;
            }

            // Keep session role and display info synced with DB
            if ($sessionUser['role'] !== $dbUser['role'] || $sessionUser['name'] !== $dbUser['name']) {
                Session::set('user', [
                    'id' => (int)$dbUser['id'],
                    'username' => $dbUser['username'],
                    'name' => $dbUser['name'],
                    'role' => $dbUser['role'],
                ]);
            }

            return true;
        } catch (\Throwable $e) {
            error_log("Auth user verification error: " . $e->getMessage());
            return false;
        }
    }

    public static function user(): ?array
    {
        return Session::get('user');
    }

    public static function id(): ?int
    {
        $user = self::user();
        return $user ? (int)$user['id'] : null;
    }

    public static function role(): ?string
    {
        $user = self::user();
        return $user ? $user['role'] : null;
    }

    public static function name(): string
    {
        $user = self::user();
        return $user ? $user['name'] : 'Tamu';
    }

    public static function isOwner(): bool
    {
        return self::role() === 'owner';
    }

    public static function isKasir(): bool
    {
        return self::role() === 'kasir';
    }
}
