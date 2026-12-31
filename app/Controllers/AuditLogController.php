<?php
// app/Controllers/AuditLogController.php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Models\AuditLog;

class AuditLogController extends Controller
{
    public function index(Request $request): void
    {
        $auditModel = new AuditLog();
        $logs = $auditModel->getLogs(150);

        $this->render('audit.index', [
            'title' => 'Audit Log & Jejak Aktivitas Sistem',
            'logs' => $logs,
        ]);
    }
}
