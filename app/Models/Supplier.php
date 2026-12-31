<?php
// app/Models/Supplier.php

namespace App\Models;

use App\Core\Model;

class Supplier extends Model
{
    protected string $table = 'suppliers';

    public function allActive(): array
    {
        return $this->fetchAll("SELECT * FROM `suppliers` WHERE `is_active` = 1 ORDER BY `name` ASC");
    }
}
