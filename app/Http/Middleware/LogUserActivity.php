<?php

namespace App\Http\Middleware;

use App\Models\ActivityLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class LogUserActivity
{
    private array $ignoredPatterns = [
        'log-activity',
        'log-activity/*',
        'token-notif',
        'dashboard-tkb/*-chart-data',
        'kategori-invoice/generate-number',
        'invoice/get-invoice-number',
        'invoice/get-barang-data/*',
        'invoice/get-potensi-profit/*',
        'invoice/getInvoices/*',
        'invoice/jenis-barang',
        'jenis-barang',
        'kategori-barang',
        'generate-sph-number',
        'generate-spl-number',
        'sph-image/*',
        '_debugbar/*',
        'favicon.ico',
    ];

    private array $sensitiveKeys = [
        '_token',
        '_method',
        'password',
        'password_confirmation',
        'current_password',
        'new_password',
        'remember_token',
        'token',
        'secret',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $userBefore = Auth::user();
        if ($userBefore && method_exists($userBefore, 'isDeveloper') && $userBefore->isDeveloper()) {
            return $next($request);
        }
        $path = ltrim($request->path(), '/');

        // Ambil snapshot data sebelum request dijalankan (untuk membandingkan perubahan saat Edit/Approval/Hapus)
        $beforeSnapshot = null;
        $targetModelInfo = null;
        try {
            if ($userBefore && !$this->shouldIgnore($request)) {
                $targetModelInfo = $this->resolveTargetModel($request, $path);
                if ($targetModelInfo) {
                    $beforeSnapshot = $this->fetchModelSnapshot($targetModelInfo['class'], $targetModelInfo['id']);
                }
            }
        } catch (\Throwable $e) {
            $beforeSnapshot = null;
        }

        $response = $next($request);
        $userAfter = Auth::user();

        // Akun Developer tidak terdeteksi / tidak dicatat di Log Activity
        if (($userAfter && method_exists($userAfter, 'isDeveloper') && $userAfter->isDeveloper())
            || ($userBefore && method_exists($userBefore, 'isDeveloper') && $userBefore->isDeveloper())) {
            return $response;
        }

        try {
            // Tangkap event Login
            if (!$userBefore && $userAfter) {
                $this->writeLog($request, $response, $userAfter, 'Login', 'Autentikasi', 'Login ke dalam sistem', [
                    'info' => 'Berhasil masuk ke sistem',
                ]);
                return $response;
            }

            // Tangkap event Logout
            if ($userBefore && !$userAfter) {
                $this->writeLog($request, $response, $userBefore, 'Logout', 'Autentikasi', 'Logout keluar dari sistem', [
                    'info' => 'Keluar dari sesi login',
                ]);
                return $response;
            }

            $user = $userAfter ?: $userBefore;
            if (!$user || $this->shouldIgnore($request)) {
                return $response;
            }

            [$module, $action, $description] = $this->resolveActivityMeta($request, $path);

            // Jangan catat aktivitas sekadar membuka/melihat halaman biasa (GET biasa)
            if ($action === null) {
                return $response;
            }

            $details = $this->buildDetails($request, $action, $targetModelInfo, $beforeSnapshot);

            $this->writeLog($request, $response, $user, $action, $module, $description, $details);
        } catch (\Throwable $e) {
            // Jangan pernah mengganggu request utama jika logging gagal
        }

        return $response;
    }

    private function shouldIgnore(Request $request): bool
    {
        foreach ($this->ignoredPatterns as $pattern) {
            if ($request->is($pattern)) {
                return true;
            }
        }

        if ($request->isMethod('GET') && $request->ajax() && !$request->is('*export*') && !$request->is('*pdf*')) {
            return true;
        }

        return false;
    }

    private function resolveTargetModel(Request $request, string $path): ?array
    {
        $route = $request->route();
        if (!$route) {
            return null;
        }

        $id = $route->parameter('id');
        if (!$id || !is_numeric($id)) {
            return null;
        }

        $lowerPath = strtolower($path);
        $modelClass = match (true) {
            str_contains($lowerPath, 'telkomsel')
                || str_contains($lowerPath, 'invoicetokabe')
                || str_contains($lowerPath, 'invoice-tokabe')
                || str_contains($lowerPath, 'tokabe-approval')
                || str_contains($lowerPath, 'tokabe-pelunasan')
                || str_contains($lowerPath, 'tokabe-batal')
                || str_contains($lowerPath, 'tokabe-delete')
                || str_contains($lowerPath, 'ubah-status-unlock-tokabe')
                || str_contains($lowerPath, 'ubah-status-lock-tokabe')
                || str_contains($lowerPath, 'ubah-status-batal-tokabe')
                || str_contains($lowerPath, 'ubah-status-lunas-tokabe')
                || str_contains($lowerPath, 'download/invoicetkb') => \App\Models\PenjualanTokabe::class,
            str_contains($lowerPath, 'kategori-invoice') => \App\Models\KategoriInvoice::class,
            str_contains($lowerPath, 'pembelian') => \App\Models\Pembelian::class,
            str_contains($lowerPath, 'beban-belanja') => \App\Models\BebanBelanja::class,
            str_contains($lowerPath, 'spt-masa') => \App\Models\SptMasa::class,
            str_contains($lowerPath, 'spj') => \App\Models\Spj::class,
            str_contains($lowerPath, 'spb') => \App\Models\Spb::class,
            str_contains($lowerPath, 'sph') => \App\Models\Sph::class,
            str_contains($lowerPath, 'spl') => \App\Models\Spl::class,
            str_contains($lowerPath, 'rekening') => \App\Models\Rekening::class,
            str_contains($lowerPath, 'budget') => \App\Models\Budget::class,
            str_contains($lowerPath, 'user') || str_contains($lowerPath, 'profile') => \App\Models\User::class,
            str_contains($lowerPath, 'item') => \App\Models\Item::class,
            default => null,
        };

        if (!$modelClass || !class_exists($modelClass)) {
            return null;
        }

        return ['class' => $modelClass, 'id' => (int) $id];
    }

    private function fetchModelSnapshot(string $modelClass, int $id): ?array
    {
        $record = $modelClass::find($id);
        if (!$record) {
            return null;
        }

        $attrs = $record->getAttributes();
        $clean = [];
        foreach ($attrs as $key => $val) {
            if (in_array(strtolower($key), $this->sensitiveKeys, true) || in_array($key, ['created_at', 'updated_at', 'deleted_at'], true)) {
                continue;
            }
            $clean[$key] = $this->formatScalarValue($val);
        }

        return $clean;
    }

    private function buildDetails(Request $request, string $action, ?array $targetModelInfo, ?array $beforeSnapshot): array
    {
        $details = [];

        // 1. Jika ada target model & snapshot sebelum request
        if ($targetModelInfo && $beforeSnapshot) {
            if ($action === 'Hapus') {
                $details['deleted_data'] = $beforeSnapshot;
            } elseif (in_array($action, ['Edit', 'Approval'], true)) {
                $afterSnapshot = $this->fetchModelSnapshot($targetModelInfo['class'], $targetModelInfo['id']);
                if ($afterSnapshot) {
                    $changes = [];
                    $allKeys = array_unique(array_merge(array_keys($beforeSnapshot), array_keys($afterSnapshot)));
                    foreach ($allKeys as $k) {
                        $oldVal = $beforeSnapshot[$k] ?? null;
                        $newVal = $afterSnapshot[$k] ?? null;
                        if ((string) $oldVal !== (string) $newVal) {
                            $changes[$k] = [
                                'old' => $oldVal === null || $oldVal === '' ? '-' : $oldVal,
                                'new' => $newVal === null || $newVal === '' ? '-' : $newVal,
                            ];
                        }
                    }
                    if (!empty($changes)) {
                        $details['changes'] = $changes;
                    }
                }
            } elseif ($action === 'Cetak / PDF') {
                // Sertakan ringkasan dokumen yang dicetak
                $summaryKeys = ['nomor_invoice', 'nomor_spj', 'nomor_spb', 'nomor_sph', 'nomor_spl', 'customer', 'perusahaan', 'total_pembayaran', 'status'];
                $docSummary = [];
                foreach ($summaryKeys as $sk) {
                    if (isset($beforeSnapshot[$sk]) && $beforeSnapshot[$sk] !== null && $beforeSnapshot[$sk] !== '') {
                        $docSummary[$sk] = $beforeSnapshot[$sk];
                    }
                }
                if (!empty($docSummary)) {
                    $details['document'] = $docSummary;
                }
            }
        }

        // 2. Tangkap payload input untuk Tambah / Edit / Approval / Request / Export
        if (!$request->isMethod('GET')) {
            $payload = $this->sanitizePayload($request->except($this->sensitiveKeys));
            if (!empty($payload)) {
                $details['payload'] = $payload;
            }
        }

        // 3. Tangkap query string jika ada (misal parameter kertas, tipe asli/copy, filter export)
        $query = $this->sanitizePayload($request->query());
        if (!empty($query)) {
            $details['query'] = $query;
        }

        return $details;
    }

    private function sanitizePayload(array $data, int $depth = 0): array
    {
        if ($depth > 2) {
            return [];
        }

        $result = [];
        $count = 0;
        foreach ($data as $key => $value) {
            if ($count >= 40) {
                $result['...'] = '(field lainnya dipersingkat)';
                break;
            }
            if (is_string($key) && in_array(strtolower($key), $this->sensitiveKeys, true)) {
                continue;
            }

            if ($value instanceof \Illuminate\Http\UploadedFile) {
                $result[$key] = '[File: ' . $value->getClientOriginalName() . ']';
            } elseif (is_array($value)) {
                $filtered = array_filter($value, fn ($v) => $v !== null && $v !== '');
                if (empty($filtered)) {
                    continue;
                }
                if (count($filtered) > 10) {
                    $result[$key] = count($filtered) . ' item';
                } else {
                    $flat = [];
                    foreach ($filtered as $subKey => $subVal) {
                        if ($subVal instanceof \Illuminate\Http\UploadedFile) {
                            $flat[$subKey] = '[File: ' . $subVal->getClientOriginalName() . ']';
                        } elseif (is_scalar($subVal)) {
                            $flat[$subKey] = $this->formatScalarValue($subVal);
                        }
                    }
                    $result[$key] = !empty($flat) ? implode(', ', $flat) : (count($filtered) . ' item');
                }
            } elseif ($value !== null && $value !== '') {
                $result[$key] = $this->formatScalarValue($value);
            } else {
                continue;
            }
            $count++;
        }

        return $result;
    }

    private function formatScalarValue($val): string
    {
        if (is_bool($val)) {
            return $val ? 'Ya' : 'Tidak';
        }
        $str = trim(strip_tags((string) $val));
        if (mb_strlen($str) > 220) {
            return mb_substr($str, 0, 220) . '...';
        }
        return $str;
    }

    private function writeLog(Request $request, Response $response, $user, string $action, string $module, string $description, array $details = []): void
    {
        $userName = $user->nama ?? $user->name ?? $user->email ?? ('User #' . $user->id);
        $userRole = $user->role ?? '-';
        $routeName = optional($request->route())->getName();
        $fullPath = '/' . ltrim($request->path(), '/');
        if ($request->getQueryString()) {
            $fullPath .= '?' . $request->getQueryString();
        }

        ActivityLog::create([
            'user_id'     => $user->id ?? null,
            'user_name'   => mb_substr((string) $userName, 0, 150),
            'user_role'   => mb_substr((string) $userRole, 0, 50),
            'method'      => strtoupper($request->method()),
            'action'      => $action,
            'module'      => $module,
            'description' => mb_substr($description, 0, 500),
            'details'     => !empty($details) ? $details : null,
            'route_name'  => $routeName ? mb_substr($routeName, 0, 150) : null,
            'url'         => mb_substr($fullPath, 0, 500),
            'ip_address'  => $request->ip(),
            'user_agent'  => mb_substr((string) $request->userAgent(), 0, 255),
            'status_code' => method_exists($response, 'getStatusCode') ? $response->getStatusCode() : null,
            'created_at'  => now(),
        ]);
    }

    private function resolveActivityMeta(Request $request, string $path): array
    {
        $lowerPath = strtolower($path);
        $method = strtoupper($request->method());
        $route = $request->route();
        $routeName = strtolower((string) optional($route)->getName());

        $idHint = '';
        if ($route) {
            $params = $route->parameters();
            foreach (['id', 'token', 'type', 'status'] as $key) {
                if (isset($params[$key]) && is_scalar($params[$key])) {
                    $idHint = " (#{$params[$key]})";
                    break;
                }
            }
        }

        $module = match (true) {
            str_contains($lowerPath, 'telkomsel') => 'Invoice Telkomsel',
            str_contains($lowerPath, 'invoicetokabe') || str_contains($lowerPath, 'invoice-tokabe') || str_contains($lowerPath, 'tokabe-approval') || str_contains($lowerPath, 'tokabe-bulk') || str_contains($lowerPath, 'tokabe-pelunasan') || str_contains($lowerPath, 'tokabe-batal') || str_contains($lowerPath, 'tokabe-delete') || str_contains($lowerPath, 'list-invoice/tokabe') || str_contains($lowerPath, 'addinvoice') || str_contains($lowerPath, 'edit-invoice') || str_contains($lowerPath, 'cetak-invoice') || str_contains($lowerPath, 'download/invoicetkb') => 'Invoice Keluar',
            str_contains($lowerPath, 'kategori-invoice') => 'Kategori Invoice',
            str_contains($lowerPath, 'pembelian') => 'Pembelian',
            str_contains($lowerPath, 'beban-belanja') => 'Beban Belanja',
            str_contains($lowerPath, 'spt-masa') => 'SPT Masa',
            str_contains($lowerPath, 'spj') => 'SPJ',
            str_contains($lowerPath, 'spb') => 'SPB',
            str_contains($lowerPath, 'sph') => 'SPH',
            str_contains($lowerPath, 'spl') => 'SPL',
            str_contains($lowerPath, 'laporan') => 'Laporan',
            str_contains($lowerPath, 'rekening') => 'Rekening',
            str_contains($lowerPath, 'budget') || str_contains($lowerPath, 'anggaran') => 'Anggaran',
            str_contains($lowerPath, 'user') || str_contains($lowerPath, 'karyawan') => 'Karyawan',
            str_contains($lowerPath, 'pelanggan') || str_contains($lowerPath, 'customer') => 'Pelanggan',
            str_contains($lowerPath, 'item') || str_contains($lowerPath, 'barang') || str_contains($lowerPath, 'material') => 'Item & Barang',
            str_contains($lowerPath, 'notifikasi') => 'Notifikasi',
            str_contains($lowerPath, 'profile') => 'Profil',
            str_contains($lowerPath, 'welcometkb') || $lowerPath === '' || $lowerPath === 'home' || str_contains($lowerPath, 'dashboard') => 'Dashboard',
            default => 'Sistem',
        };

        if (str_contains($lowerPath, 'export') || str_contains($routeName, 'export')) {
            return [$module, 'Export', "Melakukan export data {$module}{$idHint}"];
        }

        if (str_contains($lowerPath, 'cetak') || str_contains($lowerPath, 'pdf') || str_contains($lowerPath, 'download') || str_contains($routeName, 'cetak')) {
            return [$module, 'Cetak / PDF', "Mencetak / mengunduh dokumen {$module}{$idHint}"];
        }

        if ($method === 'GET' && (str_contains($lowerPath, 'ubah-status-lock') || str_contains($lowerPath, 'ubah-status-unlock') || preg_match('#/lunas$#', $lowerPath))) {
            $desc = preg_match('#/lunas$#', $lowerPath)
                ? "Mengubah status pelunasan {$module}{$idHint}"
                : "Mengubah status akses (Lock/Unlock) {$module}{$idHint}";
            return [$module, 'Approval', $desc];
        }

        if ($method === 'GET' || $method === 'HEAD') {
            return [$module, null, ''];
        }

        if (str_contains($lowerPath, 'approval') || str_contains($lowerPath, 'approve') || str_contains($lowerPath, 'reject') || str_contains($lowerPath, 'unlock') || str_contains($lowerPath, 'lock')) {
            return [$module, 'Approval', "Memproses approval / kunci akses {$module}{$idHint}"];
        }

        if (str_contains($lowerPath, 'request-')) {
            return [$module, 'Request', "Mengajukan permintaan {$module}{$idHint}"];
        }

        if (str_contains($lowerPath, 'batal')) {
            return [$module, 'Edit', "Membatalkan data {$module}{$idHint}"];
        }

        if (str_contains($lowerPath, 'lunas')) {
            return [$module, 'Edit', "Memperbarui status pelunasan {$module}{$idHint}"];
        }

        if ($method === 'DELETE' || str_contains($lowerPath, 'delete') || str_contains($lowerPath, 'hapus')) {
            return [$module, 'Hapus', "Menghapus data {$module}{$idHint}"];
        }

        if ($method === 'PUT' || $method === 'PATCH' || str_contains($lowerPath, 'update') || str_contains($lowerPath, 'edit')) {
            return [$module, 'Edit', "Mengedit / memperbarui data {$module}{$idHint}"];
        }

        if ($method === 'POST') {
            return [$module, 'Tambah', "Menambahkan / menyimpan data {$module}{$idHint}"];
        }

        return [$module, null, ''];
    }
}
