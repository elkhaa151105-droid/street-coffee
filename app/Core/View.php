<?php
// app/Core/View.php

namespace App\Core;

class View
{
    public static function render(string $viewPath, array $data = [], string $layout = 'main'): void
    {
        $baseViewsDir = dirname(__DIR__) . '/Views';
        $viewFile = $baseViewsDir . '/' . str_replace('.', '/', $viewPath) . '.php';

        if (!file_exists($viewFile)) {
            die("View file tidak ditemukan: {$viewFile}");
        }

        // Extract variables for view
        extract($data);

        // Helper closures available inside templates
        $csrfToken = Session::csrfToken();
        $csrfField = fn() => '<input type="hidden" name="_csrf_token" value="' . htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') . '">';
        $e = fn($str) => htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
        $formatRupiah = fn($amount) => 'Rp ' . number_format((float)$amount, 0, ',', '.');
        $formatDate = function($datetime, bool $withTime = true) {
            if (!$datetime) return '-';
            $ts = strtotime($datetime);
            return $withTime ? date('d-m-Y H:i', $ts) : date('d-m-Y', $ts);
        };
        $authUser = Auth::user();
        $flashes = Session::getFlashes();

        // Capture view content
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        if ($layout === 'none' || empty($layout)) {
            echo $content;
            return;
        }

        $layoutFile = $baseViewsDir . '/layouts/' . $layout . '.php';
        if (!file_exists($layoutFile)) {
            die("Layout file tidak ditemukan: {$layoutFile}");
        }

        require $layoutFile;
    }
}
