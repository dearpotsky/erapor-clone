<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Process\Process;

class BackupRestoreController extends Controller
{
    public function index()
    {
        $driver = config('database.default');
        $conn = config("database.connections.{$driver}", []);
        return view('admin.backup_restore', compact('conn', 'driver'));
    }

    public function backup()
    {
        $driver = config('database.default');
        if ($driver === 'sqlite') {
            $dbPath = config('database.connections.sqlite.database');
            if (!$dbPath || !file_exists($dbPath)) {
                return back()->withErrors(['backup' => 'File database SQLite tidak ditemukan.']);
            }
            $file = 'backup_erapor_' . date('Ymd_His') . '.sqlite';
            $tmp = storage_path('app/' . $file);
            if (!copy($dbPath, $tmp)) {
                return back()->withErrors(['backup' => 'Gagal menyalin file database SQLite.']);
            }
            session(['backup_done' => true]);
            return response()->download($tmp, $file)->deleteFileAfterSend(true);
        }

        $conn = config('database.connections.pgsql');
        $pgDump = $this->pgBin('pg_dump');
        $file = 'backup_erapor_' . date('Ymd_His') . '.sql';
        $tmp = storage_path('app/' . $file);

        $env = $this->pgEnv($conn);
        $cmd = [$pgDump, '-h', $conn['host'], '-p', (string)$conn['port'], '-U', $conn['username'], '-d', $conn['database'], '-F', 'p', '-f', $tmp];
        $process = new Process($cmd, null, $env);
        $process->setTimeout(300);
        $process->run();

        if (!$process->isSuccessful() || !file_exists($tmp)) {
            return back()->withErrors(['backup' => 'Gagal backup: ' . $process->getErrorOutput() . $process->getOutput()]);
        }
        session(['backup_done' => true]);
        return response()->download($tmp, $file)->deleteFileAfterSend(true);
    }

    public function restore(Request $request)
    {
        $driver = config('database.default');
        $request->validate(['sql_file' => 'required|file']);

        if ($driver === 'sqlite') {
            $dbPath = config('database.connections.sqlite.database');
            $uploaded = $request->file('sql_file');
            $ext = strtolower($uploaded->getClientOriginalExtension());
            if (!in_array($ext, ['sqlite', 'db', 'sqlite3'], true)) {
                return back()->withErrors(['restore' => 'Pada mode SQLite, upload file backup berformat .sqlite / .db.']);
            }
            DB::disconnect('sqlite');
            if (!copy($uploaded->getRealPath(), $dbPath)) {
                return back()->withErrors(['restore' => 'Gagal menimpa file database SQLite.']);
            }
            return back()->with('success', 'Restore database SQLite berhasil.');
        }

        $conn = config('database.connections.pgsql');
        $psql = $this->pgBin('psql');
        $path = $request->file('sql_file')->getRealPath();

        $env = $this->pgEnv($conn);
        $cmd = [$psql, '-h', $conn['host'], '-p', (string)$conn['port'], '-U', $conn['username'], '-d', $conn['database'], '-f', $path];
        $process = new Process($cmd, null, $env);
        $process->setTimeout(300);
        $process->run();

        if (!$process->isSuccessful()) {
            return back()->withErrors(['restore' => 'Gagal restore: ' . $process->getErrorOutput()]);
        }
        return back()->with('success', 'Restore database berhasil.');
    }

    private function pgBin(string $bin): string
    {
        $customDir = rtrim((string) env('PG_BIN_PATH', ''), '\\/');
        if ($customDir !== '') {
            $candidate = $customDir . DIRECTORY_SEPARATOR . $bin . (PHP_OS_FAMILY === 'Windows' ? '.exe' : '');
            if (file_exists($candidate)) return $candidate;
        }
        return $bin;
    }

    private function pgEnv(array $conn): array
    {
        $env = [];
        foreach ($_SERVER as $k => $v) { if (is_string($v)) $env[$k] = $v; }
        foreach ($_ENV as $k => $v) { if (is_string($v)) $env[$k] = $v; }
        $env['PGPASSWORD'] = (string)($conn['password'] ?? '');
        return $env;
    }
}
