<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourtCase;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'active' => 'dashboard',
            'userCount' => User::count(),
            'caseCount' => CourtCase::count(),
            'activeSubscriptionCount' => Subscription::where('status', 'active')->count(),
        ]);
    }
}
