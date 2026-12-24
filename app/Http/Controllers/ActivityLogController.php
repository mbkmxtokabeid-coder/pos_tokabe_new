<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::query()
            ->where(function ($q) {
                $q->whereNull('user_role')->orWhere('user_role', '!=', 'Developer');
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id');

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->input('user_id'));
        }

        if ($request->filled('action')) {
            $query->where('action', $request->input('action'));
        }

        if ($request->filled('module')) {
            $query->where('module', $request->input('module'));
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->input('start_date'));
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->input('end_date'));
        }

        if ($request->filled('search')) {
            $keyword = trim((string) $request->input('search'));
            $query->where(function ($q) use ($keyword) {
                $q->where('user_name', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%")
                    ->orWhere('module', 'like', "%{$keyword}%")
                    ->orWhere('url', 'like', "%{$keyword}%")
                    ->orWhere('ip_address', 'like', "%{$keyword}%");
            });
        }

        $logs = $query->paginate(25)->withQueryString();

        // Statistik ringkas
        $today = Carbon::today();
        $totalFiltered = $logs->total();
        $todayCount = ActivityLog::whereDate('created_at', $today)->count();
        $activeUsersToday = ActivityLog::whereDate('created_at', $today)
            ->whereNotNull('user_id')
            ->distinct('user_id')
            ->count('user_id');
        $mutationCount = ActivityLog::whereIn('action', ['Tambah', 'Edit', 'Ubah', 'Hapus', 'Approval'])
            ->whereDate('created_at', $today)
            ->count();

        // Opsi filter (sembunyikan akun Developer)
        $users = User::where('role', '!=', 'Developer')->orderBy('nama')->get(['id', 'nama', 'role']);
        $actions = ActivityLog::select('action')->distinct()->orderBy('action')->pluck('action');
        $modules = ActivityLog::select('module')->distinct()->orderBy('module')->pluck('module');

        return view('pages.activity-log.index', compact(
            'logs',
            'users',
            'actions',
            'modules',
            'totalFiltered',
            'todayCount',
            'activeUsersToday',
            'mutationCount'
        ));
    }

    public function clear(Request $request)
    {
        $scope = $request->input('scope', '30days');

        if ($scope === 'all') {
            $deleted = ActivityLog::query()->delete();
            $msg = "Seluruh riwayat Log Activity ({$deleted} catatan) berhasil dibersihkan.";
        } else {
            $cutoff = Carbon::now()->subDays(30);
            $deleted = ActivityLog::where('created_at', '<', $cutoff)->delete();
            $msg = "Log Activity lebih dari 30 hari ({$deleted} catatan) berhasil dibersihkan.";
        }

        return redirect()->route('activity-log.index')->with('success', $msg);
    }
}
