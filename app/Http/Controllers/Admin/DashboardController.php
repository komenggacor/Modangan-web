<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.index');
    }

    public function systemInfo(): JsonResponse
    {
        $dbConnected = false;
        try {
            DB::select('SELECT 1');
            $dbConnected = true;
        } catch (\Throwable $e) {
            $dbConnected = false;
        }

        $admin = Auth::user();
        $lastLoginAt = null;
        if ($admin && $admin->last_login_at) {
            $lastLoginAt = Carbon::parse($admin->last_login_at)
                ->timezone(config('app.timezone'))
                ->format('d M Y, H:i');
        }

        return response()->json([
            'server_status' => 'ONLINE',
            'website_version' => config('app.version', 'v1.2.0'),
            'db_status' => $dbConnected ? 'Connected' : 'Disconnected',
            'last_login' => $lastLoginAt ?? '-',
            'ts' => Carbon::now()->timestamp,
        ]);
    }
}
