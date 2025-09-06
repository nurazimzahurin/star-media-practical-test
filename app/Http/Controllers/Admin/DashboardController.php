<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UserConsent;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $consents = UserConsent::orderByDesc('created_at')->get();
        
        $last7Days = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i)->toDateString();
            $count = UserConsent::whereDate('created_at', $date)->count();
            $last7Days->push(['date' => $date, 'count' => $count]);
        }

        return view('admin.dashboard', [
            'consents' => $consents,
            'graphData' => $last7Days,
        ]);
    }
}
