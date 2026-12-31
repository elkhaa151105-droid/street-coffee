<?php
// app/Validators/Validator.php

namespace App\Validators;

use App\Core\Database;

class Validator
{
    private array $data;
    private array $rules;
    private array $errors = [];

    public function __construct(array $data, array $rules)
    {
        $this->data = $data;
        $this->rules = $rules;
    }

    public static function make(array $data, array $rules): self
    {
        $validator = new self($data, $rules);
        $validator->validate();
        return $validator;
    }

    public function validate(): bool
    {
        $this->errors = [];

        foreach ($this->rules as $field => $fieldRules) {
            $value = $this->data[$field] ?? null;
            $ruleList = is_string($fieldRules) ? explode('|', $fieldRules) : $fieldRules;

            foreach ($ruleList as $rule) {
                $params = [];
                if (str_contains($rule, ':')) {
                    [$rule, $paramStr] = explode(':', $rule, 2);
                    $params = explode(',', $paramStr);
                }

                switch ($rule) {
                    case 'required':
                        if ($value === null || trim((string)$value) === '') {
                            $this->addError($field, "Kolom " . $this->friendlyName($field) . " wajib diisi.");
                        }
                        break;

                    case 'numeric':
                        if ($value !== null && $value !== '' && !is_numeric($value)) {
                            $this->addError($field, "Kolom " . $this->friendlyName($field) . " harus berupa angka.");
                        }
                        break;

                    case 'min':
                        $min = (float)$params[0];
                        if (is_numeric($value) && (float)$value < $min) {
                            $this->addError($field, "Kolom " . $this->friendlyName($field) . " minimal {$min}.");
                        } elseif (is_string($value) && mb_strlen($value) < $min) {
                            $this->addError($field, "Kolom " . $this->friendlyName($field) . " minimal {$min} karakter.");
                        }
                        break;

                    case 'max':
                        $max = (float)$params[0];
                        if (is_numeric($value) && (float)$value > $max) {
                            $this->addError($field, "Kolom " . $this->friendlyName($field) . " maksimal {$max}.");
                        } elseif (is_string($value) && mb_strlen($value) > $max) {
                            $this->addError($field, "Kolom " . $this->friendlyName($field) . " maksimal {$max} karakter.");
                        }
                        break;

                    case 'in':
                        if ($value !== null && $value !== '' && !in_array($value, $params)) {
                            $this->addError($field, "Pilihan pada " . $this->friendlyName($field) . " tidak valid.");
                        }
                        break;

                    case 'unique':
                        // table,column,[ignore_id],[id_column]
                        $table = $params[0];
                        $column = $params[1];
                        $ignoreId = $params[2] ?? null;
                        $idCol = $params[3] ?? 'id';

                        if ($value !== null && $value !== '') {
                            $db = Database::getConnection();
                            $sql = "SELECT COUNT(*) FROM `{$table}` WHERE `{$column}` = :val";
                            $binds = ['val' => $value];
                            if ($ignoreId !== null && $ignoreId !== '') {
                                $sql .= " AND `{$idCol}` != :ignore_id";
                                $binds['ignore_id'] = $ignoreId;
                            }
                            $stmt = $db->prepare($sql);
                            $stmt->execute($binds);
                            if ((int)$stmt->fetchColumn() > 0) {
                                $this->addError($field, $this->friendlyName($field) . " sudah digunakan, gunakan nilai lain.");
                            }
                        }
                        break;
                }
            }
        }

        return empty($this->errors);
    }

    public function passes(): bool
    {
        return empty($this->errors);
    }

    public function fails(): bool
    {
        return !empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function firstError(): ?string
    {
        foreach ($this->errors as $errList) {
            return $errList[0] ?? null;
        }
        return null;
    }

    private function addError(string $field, string $message): void
    {
        $this->errors[$field][] = $message;
    }

    private function friendlyName(string $field): string
    {
        $names = [
            'username' => 'Username',
            'password' => 'Password',
            'name' => 'Nama',
            'sku' => 'SKU',
            'category_id' => 'Kategori',
            'base_price' => 'Harga Dasar',
            'product_type' => 'Tipe Produk',
            'unit' => 'Satuan',
            'code' => 'Kode',
            'stock_balance' => 'Saldo Stok',
            'min_stock' => 'Stok Minimum',
            'unit_cost' => 'Harga Pokok Satuan',
            'opening_cash' => 'Modal Kas Awal',
            'actual_cash' => 'Kas Fisik Aktual',
            'amount' => 'Nominal',
            'expense_date' => 'Tanggal Pengeluaran',
        ];
        return $names[$field] ?? ucfirst(str_replace('_', ' ', $field));
    }
}
