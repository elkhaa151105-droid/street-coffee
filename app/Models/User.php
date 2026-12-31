<?php
// app/Models/User.php

namespace App\Models;

use App\Core\Model;

class User extends Model
{
    protected string $table = 'users';

    public function findByUsername(string $username): ?array
    {
        return $this->fetch("SELECT * FROM `users` WHERE `username` = :username LIMIT 1", ['username' => $username]);
    }

    public function allUsers(): array
    {
        return $this->fetchAll("SELECT `id`, `username`, `name`, `role`, `is_active`, `created_at` FROM `users` ORDER BY `role` ASC, `name` ASC");
    }
}
