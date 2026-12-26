<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class DeveloperController extends Controller
{
    /**
     * Allowlist perintah Artisan yang boleh dijalankan dari Developer Panel.
     */
    private const ALLOWED_ARTISAN_COMMANDS = [
        'optimize:clear' => 'Clear All (optimize:clear)',
        'cache:clear'    => 'Clear Application Cache',
        'config:clear'   => 'Clear Config Cache',
        'route:clear'    => 'Clear Route Cache',
        'view:clear'     => 'Clear Compiled Views',
        'config:cache'   => 'Rebuild Config Cache',
        'route:cache'    => 'Rebuild Route Cache',
        'view:cache'     => 'Rebuild View Cache',
        'optimize'       => 'Optimize All (config + route)',
    ];

    /**
     * Overview & System Health + Cache Tools + Maintenance Toggle + Quick Impersonate.
     */
    public function index()
    {
        $health = $this->collectSystemHealth();
        $maintenance = $this->getMaintenanceStatus();
        $allowedCommands = self::ALLOWED_ARTISAN_COMMANDS;
        $users = User::orderByRaw("CASE WHEN role = 'Developer' THEN 0 WHEN role = 'Pemilik' THEN 1 ELSE 2 END")
            ->orderBy('nama')
            ->get();

        $logFiles = $this->getLogFilesList();

        return response()
            ->view('pages.developer.index', compact(
                'health',
                'maintenance',
                'allowedCommands',
                'users',
                'logFiles'
            ))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    /**
     * Jalankan perintah Artisan berbasis allowlist.
     */
    public function runArtisan(Request $request)
    {
        $command = (string) $request->input('command', '');

        if ($command === '__run_all__') {
            $lines = [];
            $results = [];
            $failedCount = 0;

            foreach (array_keys(self::ALLOWED_ARTISAN_COMMANDS) as $cmd) {
                try {
                    $exitCode = Artisan::call($cmd);
                    $output = trim((string) Artisan::output());
                    $ok = ($exitCode === 0);
                    if (!$ok) {
                        $failedCount++;
                    }
                    $statusLabel = $ok ? 'OK' : "EXIT {$exitCode}";
                    $lines[] = "[{$statusLabel}] php artisan {$cmd}" . ($output !== '' ? "\n  " . str_replace("\n", "\n  ", $output) : '');
                    $results[$cmd] = ['status' => $statusLabel, 'exit_code' => $exitCode];
                } catch (\Throwable $e) {
                    $failedCount++;
                    $lines[] = "[GAGAL] php artisan {$cmd}\n  " . $e->getMessage();
                    $results[$cmd] = ['status' => 'ERROR', 'error' => Str::limit($e->getMessage(), 200)];
                }
            }

            $total = count(self::ALLOWED_ARTISAN_COMMANDS);
            $successCount = $total - $failedCount;
            $fullOutput = implode("\n\n", $lines);

            $this->logDeveloperAction(
                $request,
                'Artisan Run All',
                "Menjalankan semua perintah cache & optimasi ({$successCount}/{$total} berhasil)",
                ['results' => $results]
            );

            $flashKey = $failedCount === 0 ? 'dev_success' : 'dev_success';
            $message = $failedCount === 0
                ? "Semua {$total} perintah cache & optimasi berhasil dijalankan."
                : "Selesai menjalankan semua perintah ({$successCount}/{$total} berhasil, {$failedCount} gagal — lihat detail di bawah).";

            return redirect()->route('developer.index')
                ->with($flashKey, $message)
                ->with('dev_output', $fullOutput);
        }

        if (!array_key_exists($command, self::ALLOWED_ARTISAN_COMMANDS)) {
            return redirect()->route('developer.index')
                ->with('dev_error', 'Perintah Artisan tidak diizinkan.');
        }

        try {
            $exitCode = Artisan::call($command);
            $output = trim((string) Artisan::output());

            $this->logDeveloperAction(
                $request,
                'Artisan Command',
                "Menjalankan perintah artisan: {$command}",
                [
                    'command'   => $command,
                    'exit_code' => $exitCode,
                    'output'    => Str::limit($output, 1000),
                ]
            );

            return redirect()->route('developer.index')
                ->with('dev_success', "Perintah `php artisan {$command}` berhasil dijalankan.")
                ->with('dev_output', $output !== '' ? $output : 'Selesai tanpa output tambahan.');
        } catch (\Throwable $e) {
            return redirect()->route('developer.index')
                ->with('dev_error', "Gagal menjalankan `{$command}`: " . $e->getMessage());
        }
    }

    /**
     * Toggle Maintenance Mode dengan secret bypass otomatis agar Developer tidak terkunci.
     */
    public function toggleMaintenance(Request $request)
    {
        try {
            if (app()->isDownForMaintenance()) {
                Artisan::call('up');

                $this->logDeveloperAction(
                    $request,
                    'Maintenance Off',
                    'Menonaktifkan Maintenance Mode (aplikasi kembali online)',
                    ['status' => 'up']
                );

                return redirect()->route('developer.index')
                    ->with('dev_success', 'Maintenance Mode berhasil dinonaktifkan. Aplikasi kembali online.');
            }

            $secret = Str::random(32);
            Artisan::call('down', ['--secret' => $secret]);

            $this->logDeveloperAction(
                $request,
                'Maintenance On',
                'Mengaktifkan Maintenance Mode dengan secret bypass URL',
                ['status' => 'down', 'has_secret' => true]
            );

            // Arahkan Developer ke bypass URL agar cookie bypass langsung terset otomatis
            return redirect()->to(url('/' . $secret));
        } catch (\Throwable $e) {
            return redirect()->route('developer.index')
                ->with('dev_error', 'Gagal mengubah status Maintenance Mode: ' . $e->getMessage());
        }
    }

    /**
     * Log Viewer (storage/logs/*.log) dengan proteksi path traversal, filter level, & search.
     */
    public function logs(Request $request)
    {
        $logFiles = $this->getLogFilesList();
        $selectedFile = (string) $request->query('file', '');

        if ($selectedFile === '' && !empty($logFiles)) {
            $selectedFile = $logFiles[0]['name'];
        }

        $levelFilter = strtoupper(trim((string) $request->query('level', 'ALL')));
        $search = trim((string) $request->query('search', ''));
        $entries = [];
        $fileMeta = null;
        $truncated = false;

        if ($selectedFile !== '') {
            $resolvedPath = $this->resolveSafeLogPath($selectedFile);
            if ($resolvedPath && is_file($resolvedPath)) {
                $fileSize = (int) filesize($resolvedPath);
                $fileMeta = [
                    'name'       => basename($resolvedPath),
                    'size'       => $fileSize,
                    'size_human' => $this->formatBytes($fileSize),
                    'modified'   => date('Y-m-d H:i:s', (int) filemtime($resolvedPath)),
                ];

                $maxReadBytes = 512 * 1024; // Baca maksimal 512 KB terakhir agar tidak kehabisan memori
                $rawContent = $this->readFileTail($resolvedPath, $maxReadBytes, $truncated);
                $entries = $this->parseLogEntries($rawContent, $levelFilter, $search);
            }
        }

        return view('pages.developer.logs', compact(
            'logFiles',
            'selectedFile',
            'levelFilter',
            'search',
            'entries',
            'fileMeta',
            'truncated'
        ));
    }

    /**
     * Download file log secara aman.
     */
    public function downloadLog(Request $request)
    {
        $filename = (string) $request->query('file', '');
        $resolvedPath = $this->resolveSafeLogPath($filename);

        if (!$resolvedPath || !is_file($resolvedPath)) {
            return redirect()->route('developer.logs')
                ->with('dev_error', 'File log tidak ditemukan atau tidak valid.');
        }

        return response()->download($resolvedPath, basename($resolvedPath));
    }

    /**
     * Kosongkan isi file log.
     */
    public function clearLog(Request $request)
    {
        $filename = (string) $request->input('file', '');
        $resolvedPath = $this->resolveSafeLogPath($filename);

        if (!$resolvedPath || !is_file($resolvedPath)) {
            return redirect()->route('developer.logs')
                ->with('dev_error', 'File log tidak ditemukan atau tidak valid.');
        }

        $sizeBefore = (int) filesize($resolvedPath);
        file_put_contents($resolvedPath, '');

        $this->logDeveloperAction(
            $request,
            'Log Clear',
            "Mengosongkan file log: " . basename($resolvedPath),
            ['file' => basename($resolvedPath), 'size_before' => $this->formatBytes($sizeBefore)]
        );

        return redirect()->route('developer.logs', ['file' => basename($resolvedPath)])
            ->with('dev_success', 'File log ' . basename($resolvedPath) . ' berhasil dikosongkan.');
    }

    /**
     * Hapus file log.
     */
    public function deleteLog(Request $request)
    {
        $filename = (string) $request->input('file', '');
        $resolvedPath = $this->resolveSafeLogPath($filename);

        if (!$resolvedPath || !is_file($resolvedPath)) {
            return redirect()->route('developer.logs')
                ->with('dev_error', 'File log tidak ditemukan atau tidak valid.');
        }

        $safeName = basename($resolvedPath);
        @unlink($resolvedPath);

        $this->logDeveloperAction(
            $request,
            'Log Delete',
            "Menghapus file log: {$safeName}",
            ['file' => $safeName]
        );

        return redirect()->route('developer.logs')
            ->with('dev_success', "File log {$safeName} berhasil dihapus.");
    }

    /**
     * Database & Migration Inspector (Read-Only).
     */
    public function database()
    {
        $dbName = (string) config('database.connections.' . config('database.default') . '.database', '');
        $tables = [];
        $totalSizeBytes = 0;
        $totalRows = 0;
        $dbError = null;

        try {
            $rows = DB::select("
                SELECT
                    TABLE_NAME AS name,
                    ENGINE AS engine,
                    TABLE_ROWS AS row_count,
                    DATA_LENGTH AS data_length,
                    INDEX_LENGTH AS index_length,
                    (DATA_LENGTH + INDEX_LENGTH) AS total_length,
                    TABLE_COLLATION AS collation,
                    UPDATE_TIME AS updated_at
                FROM information_schema.TABLES
                WHERE TABLE_SCHEMA = ?
                ORDER BY (DATA_LENGTH + INDEX_LENGTH) DESC, TABLE_NAME ASC
            ", [$dbName]);

            foreach ($rows as $row) {
                $size = (int) ($row->total_length ?? 0);
                $estRows = (int) ($row->row_count ?? 0);
                $totalSizeBytes += $size;
                $totalRows += $estRows;

                $tables[] = [
                    'name'        => $row->name,
                    'engine'      => $row->engine ?: '-',
                    'rows'        => $estRows,
                    'data_size'   => $this->formatBytes((int) ($row->data_length ?? 0)),
                    'index_size'  => $this->formatBytes((int) ($row->index_length ?? 0)),
                    'total_size'  => $this->formatBytes($size),
                    'total_bytes' => $size,
                    'collation'   => $row->collation ?: '-',
                ];
            }
        } catch (\Throwable $e) {
            $dbError = $e->getMessage();
        }

        // Inspeksi status migrasi (Ran vs Pending)
        $ranMap = [];
        try {
            $ranRows = DB::table('migrations')->orderBy('batch')->orderBy('id')->get();
            foreach ($ranRows as $m) {
                $ranMap[$m->migration] = (int) $m->batch;
            }
        } catch (\Throwable $e) {
            $ranMap = [];
        }

        $migrationFiles = [];
        $migDir = database_path('migrations');
        if (is_dir($migDir)) {
            foreach (File::files($migDir) as $file) {
                if ($file->getExtension() !== 'php') {
                    continue;
                }
                $name = pathinfo($file->getFilename(), PATHINFO_FILENAME);
                $isRan = array_key_exists($name, $ranMap);
                $migrationFiles[] = [
                    'name'   => $name,
                    'status' => $isRan ? 'Ran' : 'Pending',
                    'batch'  => $isRan ? $ranMap[$name] : null,
                ];
            }
            usort($migrationFiles, fn ($a, $b) => strcmp($b['name'], $a['name']));
        }

        $ranCount = count(array_filter($migrationFiles, fn ($m) => $m['status'] === 'Ran'));
        $pendingCount = count($migrationFiles) - $ranCount;
        $totalSizeHuman = $this->formatBytes($totalSizeBytes);

        return view('pages.developer.database', compact(
            'dbName',
            'tables',
            'totalSizeHuman',
            'totalRows',
            'dbError',
            'migrationFiles',
            'ranCount',
            'pendingCount'
        ));
    }

    /**
     * Route List Inspector (Read-Only) dengan filter HTTP Method & pencarian.
     */
    public function routes(Request $request)
    {
        $methodFilter = strtoupper(trim((string) $request->query('method', 'ALL')));
        $search = trim((string) $request->query('search', ''));

        $routes = [];
        foreach (Route::getRoutes() as $route) {
            $methods = array_values(array_diff($route->methods(), ['HEAD']));
            if (empty($methods)) {
                $methods = ['GET'];
            }

            if ($methodFilter !== 'ALL' && !in_array($methodFilter, $methods, true)) {
                continue;
            }

            $uri = $route->uri();
            $name = $route->getName() ?: '-';
            $action = $route->getActionName();
            $middlewares = $route->gatherMiddleware();
            $middlewareStr = implode(', ', array_map(fn ($m) => is_string($m) ? $m : 'Closure', $middlewares));

            if ($search !== '') {
                $haystack = strtolower("{$uri} {$name} {$action} {$middlewareStr}");
                if (!str_contains($haystack, strtolower($search))) {
                    continue;
                }
            }

            $routes[] = [
                'methods'    => $methods,
                'uri'        => '/' . ltrim($uri, '/'),
                'name'       => $name,
                'action'     => $action,
                'middleware' => $middlewareStr ?: '-',
            ];
        }

        return view('pages.developer.routes', compact('routes', 'methodFilter', 'search'));
    }

    /**
     * Mulai mode Impersonate (Login Sebagai User Lain).
     * Hindari 419 Page Expired: JANGAN panggil session()->regenerate() setelah Auth::login(),
     * panggil session()->save() sebelum redirect, dan redirect ke named route.
     */
    public function startImpersonate(Request $request, $id)
    {
        $developer = Auth::user();
        if (!$developer || !$developer->isDeveloper()) {
            abort(403, 'Hanya Developer yang dapat menggunakan fitur Impersonate.');
        }

        $targetUser = User::findOrFail($id);
        if ((int) $targetUser->id === (int) $developer->id) {
            return redirect()->back()->with('dev_error', 'Tidak dapat melakukan impersonate ke akun Anda sendiri.');
        }

        $this->logDeveloperAction(
            $request,
            'Impersonate Start',
            "Developer {$developer->nama} mulai impersonate sebagai {$targetUser->nama} ({$targetUser->role})",
            [
                'developer_id'    => $developer->id,
                'target_user_id'  => $targetUser->id,
                'target_nama'     => $targetUser->nama,
                'target_email'    => $targetUser->email,
                'target_role'     => $targetUser->role,
                'target_status'   => $targetUser->status,
            ],
            $developer
        );

        $request->session()->put([
            'impersonator_id'    => $developer->id,
            'impersonator_name'  => $developer->nama,
            'impersonator_email' => $developer->email,
            'impersonated_at'    => now()->toDateTimeString(),
        ]);

        Auth::login($targetUser);
        $request->session()->save();

        return redirect()->route('dashboard.tkb')
            ->with('success', "Mode Impersonate aktif: login sebagai {$targetUser->nama} ({$targetUser->role}).");
    }

    /**
     * Keluar dari mode Impersonate dan kembali ke akun Developer.
     * Route ini berada di luar middleware `developer` & `status`.
     */
    public function leaveImpersonate(Request $request)
    {
        $impersonatorId = $request->session()->get('impersonator_id');
        if (!$impersonatorId) {
            return redirect()->route('dashboard.tkb');
        }

        $developer = User::find($impersonatorId);
        $impersonatedUser = Auth::user();

        if (!$developer || !$developer->isDeveloper() || $developer->status !== 'Aktif') {
            $request->session()->forget([
                'impersonator_id',
                'impersonator_name',
                'impersonator_email',
                'impersonated_at',
            ]);
            Auth::logout();
            $request->session()->save();

            return redirect()->route('login')->with('error', 'Sesi impersonate tidak valid.');
        }

        $this->logDeveloperAction(
            $request,
            'Impersonate Stop',
            "Developer {$developer->nama} keluar dari mode impersonate" . ($impersonatedUser ? " ({$impersonatedUser->nama})" : ''),
            [
                'developer_id'      => $developer->id,
                'previous_user_id'  => $impersonatedUser?->id,
                'previous_nama'     => $impersonatedUser?->nama,
                'previous_role'     => $impersonatedUser?->role,
            ],
            $developer
        );

        $request->session()->forget([
            'impersonator_id',
            'impersonator_name',
            'impersonator_email',
            'impersonated_at',
        ]);

        Auth::login($developer);
        $request->session()->save();

        return redirect()->route('developer.index')
            ->with('dev_success', "Kembali ke akun Developer ({$developer->nama}).");
    }

    // =========================================================================
    // INTERNAL HELPERS
    // =========================================================================

    private function collectSystemHealth(): array
    {
        $dbStatus = 'Connected';
        $dbVersion = '-';
        $dbDriver = (string) config('database.default', 'mysql');
        $dbName = (string) config("database.connections.{$dbDriver}.database", '-');

        try {
            DB::connection()->getPdo();
            $verRow = DB::selectOne('SELECT VERSION() AS ver');
            $dbVersion = $verRow->ver ?? '-';
        } catch (\Throwable $e) {
            $dbStatus = 'Error: ' . Str::limit($e->getMessage(), 120);
        }

        $basePath = base_path();
        $diskFree = @disk_free_space($basePath);
        $diskTotal = @disk_total_space($basePath);
        $diskUsedPct = ($diskTotal && $diskTotal > 0 && $diskFree !== false)
            ? round((($diskTotal - $diskFree) / $diskTotal) * 100, 1)
            : 0;

        $dirs = [
            'storage/'          => storage_path(),
            'storage/logs'      => storage_path('logs'),
            'storage/framework' => storage_path('framework'),
            'bootstrap/cache'   => base_path('bootstrap/cache'),
        ];

        $permissions = [];
        foreach ($dirs as $label => $path) {
            $permissions[] = [
                'label'    => $label,
                'exists'   => is_dir($path),
                'readable' => is_readable($path),
                'writable' => is_writable($path),
            ];
        }

        $requiredExtensions = [
            'pdo', 'pdo_mysql', 'mbstring', 'openssl', 'curl',
            'fileinfo', 'gd', 'zip', 'bcmath', 'intl', 'json', 'xml',
        ];
        $extensions = [];
        foreach ($requiredExtensions as $ext) {
            $extensions[] = [
                'name'   => $ext,
                'loaded' => extension_loaded($ext),
            ];
        }

        return [
            'php_version'     => PHP_VERSION,
            'laravel_version' => app()->version(),
            'app_env'         => (string) config('app.env'),
            'app_debug'       => (bool) config('app.debug'),
            'app_timezone'    => (string) config('app.timezone'),
            'app_locale'      => (string) config('app.locale'),
            'db_status'       => $dbStatus,
            'db_connected'    => $dbStatus === 'Connected',
            'db_driver'       => $dbDriver,
            'db_name'         => $dbName,
            'db_version'      => $dbVersion,
            'cache_driver'    => (string) config('cache.default'),
            'session_driver'  => (string) config('session.driver'),
            'queue_driver'    => (string) config('queue.default'),
            'mail_driver'     => (string) config('mail.default'),
            'log_channel'     => (string) config('logging.default'),
            'memory_limit'    => (string) ini_get('memory_limit'),
            'upload_max'      => (string) ini_get('upload_max_filesize'),
            'post_max'        => (string) ini_get('post_max_size'),
            'max_exec_time'   => (string) ini_get('max_execution_time') . 's',
            'disk_free'       => $diskFree !== false ? $this->formatBytes((int) $diskFree) : '-',
            'disk_total'      => $diskTotal !== false ? $this->formatBytes((int) $diskTotal) : '-',
            'disk_used_pct'   => $diskUsedPct,
            'permissions'     => $permissions,
            'extensions'      => $extensions,
        ];
    }

    private function getMaintenanceStatus(): array
    {
        $isDown = app()->isDownForMaintenance();
        $secret = null;

        if ($isDown) {
            $downFile = storage_path('framework/down');
            if (is_file($downFile)) {
                $decoded = json_decode((string) file_get_contents($downFile), true);
                if (is_array($decoded) && !empty($decoded['secret'])) {
                    $secret = (string) $decoded['secret'];
                }
            }
        }

        return [
            'is_down'    => $isDown,
            'secret'     => $secret,
            'bypass_url' => $secret ? url('/' . $secret) : null,
        ];
    }

    private function getLogFilesList(): array
    {
        $logDir = storage_path('logs');
        if (!is_dir($logDir)) {
            return [];
        }

        $files = [];
        foreach (File::files($logDir) as $file) {
            if (strtolower($file->getExtension()) !== 'log') {
                continue;
            }
            $size = (int) $file->getSize();
            $files[] = [
                'name'       => $file->getFilename(),
                'size'       => $size,
                'size_human' => $this->formatBytes($size),
                'modified'   => $file->getMTime(),
                'modified_str' => date('Y-m-d H:i:s', $file->getMTime()),
            ];
        }

        usort($files, fn ($a, $b) => $b['modified'] <=> $a['modified']);
        return $files;
    }

    /**
     * Proteksi path traversal ketat untuk file di storage/logs/*.log.
     */
    private function resolveSafeLogPath(string $filename): ?string
    {
        $filename = trim($filename);
        if ($filename === '' || basename($filename) !== $filename) {
            return null;
        }

        if (!preg_match('/^[A-Za-z0-9._-]+\.log$/', $filename)) {
            return null;
        }

        $logRoot = realpath(storage_path('logs'));
        if (!$logRoot) {
            return null;
        }

        $fullPath = realpath($logRoot . DIRECTORY_SEPARATOR . $filename);
        if (!$fullPath) {
            return null;
        }

        $normalizedRoot = rtrim($logRoot, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        if (!str_starts_with($fullPath, $normalizedRoot)) {
            return null;
        }

        return $fullPath;
    }

    private function readFileTail(string $path, int $maxBytes, bool &$truncated): string
    {
        $size = (int) filesize($path);
        $truncated = false;

        if ($size === 0) {
            return '';
        }

        $fh = @fopen($path, 'rb');
        if (!$fh) {
            return '';
        }

        if ($size > $maxBytes) {
            $truncated = true;
            fseek($fh, -$maxBytes, SEEK_END);
            // Lewati baris pertama yang mungkin terpotong di tengah
            fgets($fh);
        }

        $content = stream_get_contents($fh);
        fclose($fh);

        return is_string($content) ? $content : '';
    }

    private function parseLogEntries(string $raw, string $levelFilter, string $search): array
    {
        if (trim($raw) === '') {
            return [];
        }

        $pattern = '/^\[(\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2})\]\s+([a-zA-Z0-9_-]+)\.([A-Z]+):\s?(.*)$/m';
        preg_match_all($pattern, $raw, $matches, PREG_OFFSET_CAPTURE);

        $entries = [];
        $count = count($matches[0]);

        if ($count === 0) {
            $lines = array_filter(explode("\n", trim($raw)));
            foreach (array_reverse(array_slice($lines, -300)) as $line) {
                if ($search !== '' && stripos($line, $search) === false) {
                    continue;
                }
                $entries[] = [
                    'timestamp' => '-',
                    'env'       => '-',
                    'level'     => 'INFO',
                    'message'   => $line,
                    'stack'     => '',
                ];
            }
            return $entries;
        }

        for ($i = 0; $i < $count; $i++) {
            $startOffset = $matches[0][$i][1] + strlen($matches[0][$i][0]);
            $endOffset = ($i + 1 < $count) ? $matches[0][$i + 1][1] : strlen($raw);
            $stack = trim(substr($raw, $startOffset, $endOffset - $startOffset));

            $level = strtoupper($matches[3][$i][0]);
            $message = trim($matches[4][$i][0]);

            if ($levelFilter !== 'ALL' && $level !== $levelFilter) {
                continue;
            }

            if ($search !== '') {
                $haystack = $matches[1][$i][0] . ' ' . $level . ' ' . $message . ' ' . $stack;
                if (stripos($haystack, $search) === false) {
                    continue;
                }
            }

            $entries[] = [
                'timestamp' => $matches[1][$i][0],
                'env'       => $matches[2][$i][0],
                'level'     => $level,
                'message'   => $message,
                'stack'     => $stack,
            ];
        }

        // Tampilkan terbaru di atas, batasi 300 entri agar browser tetap ringan
        return array_slice(array_reverse($entries), 0, 300);
    }

    private function formatBytes(int $bytes): string
    {
        if ($bytes <= 0) {
            return '0 B';
        }
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $pow = (int) floor(log($bytes, 1024));
        $pow = min($pow, count($units) - 1);
        $val = $bytes / (1024 ** $pow);

        return number_format($val, $pow === 0 ? 0 : 2) . ' ' . $units[$pow];
    }

    private function logDeveloperAction(
        Request $request,
        string $action,
        string $description,
        array $details = [],
        ?User $actor = null
    ): void {
        try {
            $user = $actor ?: Auth::user();
            ActivityLog::create([
                'user_id'     => $user?->id,
                'user_name'   => $user?->nama ?: 'Developer',
                'user_role'   => $user?->role ?: 'Developer',
                'method'      => strtoupper($request->method()),
                'action'      => $action,
                'module'      => 'Developer Panel',
                'description' => $description,
                'details'     => $details,
                'route_name'  => optional($request->route())->getName(),
                'url'         => $request->fullUrl(),
                'ip_address'  => $request->ip(),
                'user_agent'  => Str::limit((string) $request->userAgent(), 255),
                'status_code' => 200,
                'created_at'  => now(),
            ]);
        } catch (\Throwable $e) {
            // Jangan gagalkan aksi utama bila penulisan audit log bermasalah
        }
    }
}
