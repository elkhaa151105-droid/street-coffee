<?php
// app/Core/Controller.php

namespace App\Core;

class Controller
{
    protected function render(string $view, array $data = [], string $layout = 'main'): void
    {
        View::render($view, $data, $layout);
    }

    protected function json(mixed $data, int $statusCode = 200): void
    {
        Response::json($data, $statusCode);
    }

    protected function redirect(string $url): void
    {
        Response::redirect($url);
    }

    protected function flash(string $type, string $message): void
    {
        Session::flash($type, $message);
    }

    protected function auditLog(string $action, string $entityType, ?int $entityId = null, ?array $oldValues = null, ?array $newValues = null, ?string $details = null): void
    {
        try {
            $db = Database::getConnection();
            $stmt = $db->prepare("
                INSERT INTO `audit_logs` (`user_id`, `action`, `entity_type`, `entity_id`, `old_values`, `new_values`, `details`, `ip_address`, `user_agent`)
                VALUES (:user_id, :action, :entity_type, :entity_id, :old_values, :new_values, :details, :ip_address, :user_agent)
            ");
            $request = new Request();
            $stmt->execute([
                'user_id' => Auth::id(),
                'action' => $action,
                'entity_type' => $entityType,
                'entity_id' => $entityId,
                'old_values' => $oldValues ? json_encode($oldValues, JSON_UNESCAPED_UNICODE) : null,
                'new_values' => $newValues ? json_encode($newValues, JSON_UNESCAPED_UNICODE) : null,
                'details' => $details,
                'ip_address' => $request->ip(),
                'user_agent' => substr($request->userAgent(), 0, 250),
            ]);
        } catch (\Throwable $e) {
            error_log("Failed to write audit log: " . $e->getMessage());
        }
    }
}
