<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SiteBackup;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BackupController extends Controller
{
    public function store(SiteBackup $backup): RedirectResponse
    {
        $backup->create();

        return redirect()->to(route('dashboard').'#settings')
            ->with('settings_success', 'Zaxira nusxa olindi. Uni yuklab, hostingdan tashqarida saqlang.');
    }

    public function download(string $backup, SiteBackup $backups): BinaryFileResponse
    {
        $path = $backups->pathFor($backup);
        if ($path === null) {
            abort(404);
        }

        return response()->download($path, $backup, [
            'Content-Type' => 'application/zip',
        ]);
    }
}
