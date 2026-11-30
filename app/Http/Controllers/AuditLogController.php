<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::with('user')
            ->latest();

        // Pencarian
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhere('action', 'like', "%{$search}%")
                    ->orWhere('table_name', 'like', "%{$search}%")
                    ->orWhere('record_id', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        // Filter jenis aktivitas
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        // Filter pengguna
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter tanggal mulai
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        // Filter tanggal akhir
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $auditLogs = $query->paginate(15)->withQueryString();

        // Data ringkasan
        $totalActivities = AuditLog::count();

        $todayActivities = AuditLog::whereDate(
            'created_at',
            today()
        )->count();

        $totalUsers = AuditLog::whereNotNull('user_id')
            ->distinct('user_id')
            ->count('user_id');

        // Daftar pengguna untuk filter
        $users = User::orderBy('name')->get([
            'id',
            'name',
            'email',
        ]);

        return view('audit-logs.index', compact(
            'auditLogs',
            'totalActivities',
            'todayActivities',
            'totalUsers',
            'users'
        ));
    }

    public function show(AuditLog $auditLog)
    {
        $auditLog->load('user');

        return view('audit-logs.show', compact('auditLog'));
    }
}
