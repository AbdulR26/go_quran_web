<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class ActivityLogController extends Controller
{
    /**
     * Display a listing of the activity logs.
     */
    public function index(Request $request): View|JsonResponse
    {
        // Only admins can see audit logs
        if (!auth()->user()->hasRole('admin')) {
            abort(403);
        }

        if ($request->ajax()) {
            $query = ActivityLog::with('user');

            // Filter by User
            if ($request->filled('user_id')) {
                $query->where('user_id', $request->input('user_id'));
            }

            // Filter by Channel (web/api)
            if ($request->filled('channel')) {
                $query->where('channel', $request->input('channel'));
            }

            // Filter by Action Type
            if ($request->filled('action')) {
                $query->where('action', $request->input('action'));
            }

            // Filter by Date Range
            if ($request->filled('start_date') && $request->filled('end_date')) {
                $query->whereBetween('created_at', [
                    $request->input('start_date') . ' 00:00:00',
                    $request->input('end_date') . ' 23:59:59'
                ]);
            }

            return DataTables::of($query)
                ->addColumn('user', function (ActivityLog $log) {
                    if ($log->user) {
                        return '<div style="display:flex; align-items:center; gap:8px;">' .
                            '<div style="width:30px; height:30px; border-radius:50%; background:var(--primary-light); color:var(--primary-color); display:flex; align-items:center; justify-content:center; font-weight:700; font-size:12px;">' .
                            strtoupper(substr($log->user->name, 0, 1)) .
                            '</div>' .
                            '<span style="font-weight:600;">' . e($log->user->name) . '</span>' .
                            '</div>';
                    }
                    return '<span class="text-muted" style="font-style:italic;"><i class="bi bi-person-slash"></i> Tamu / Sistem</span>';
                })
                ->editColumn('channel', function (ActivityLog $log) {
                    $class = $log->channel === 'api' ? 'info' : 'primary';
                    $label = strtoupper($log->channel);
                    return '<span class="badge-status badge-' . $class . '" style="font-size:11px; padding:4px 8px;">' . $label . '</span>';
                })
                ->editColumn('action', function (ActivityLog $log) {
                    $badgeMap = [
                        'login' => 'success',
                        'logout' => 'draft',
                        'login_failed' => 'danger',
                        'create' => 'info',
                        'update' => 'warning',
                        'delete' => 'danger',
                    ];
                    $class = $badgeMap[$log->action] ?? 'draft';
                    $label = str_replace('_', ' ', strtoupper($log->action));
                    return '<span class="badge-status badge-' . $class . '" style="font-size:11px; padding:4px 8px;">' . e($label) . '</span>';
                })
                ->editColumn('created_at', function (ActivityLog $log) {
                    return $log->created_at->format('d M Y, H:i:s');
                })
                ->addColumn('action_btn', function (ActivityLog $log) {
                    $propertiesBase64 = $log->properties ? base64_encode(json_encode($log->properties)) : base64_encode('{}');
                    
                    return '<button type="button" class="btn-action btn-show btn-view-log-details" ' .
                        'data-ip="' . e($log->ip_address) . '" ' .
                        'data-ua="' . e($log->user_agent) . '" ' .
                        'data-url="' . e($log->url) . '" ' .
                        'data-method="' . e($log->method) . '" ' .
                        'data-properties="' . $propertiesBase64 . '" ' .
                        'data-desc="' . e($log->description) . '" ' .
                        'data-action="' . e($log->action) . '" ' .
                        'data-time="' . $log->created_at->format('d M Y, H:i:s') . '" ' .
                        'title="Lihat Detail Log"><i class="bi bi-info-circle"></i> Detail</button>';
                })
                ->rawColumns(['user', 'channel', 'action', 'action_btn'])
                ->make(true);
        }

        $users = User::orderBy('name')->get();
        
        $actions = ActivityLog::select('action')->distinct()->pluck('action');

        return view('activity-logs.index', compact('users', 'actions'));
    }
}
