<?php

namespace App\Http\Controllers\IrAssist;

use App\Http\Controllers\Controller;
use App\Models\CourtCase;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        $recentCases = $user->recentViews()
            ->whereNotNull('case_id')
            ->with('courtCase.topics')
            ->latest('viewed_at')
            ->limit(3)
            ->get();

        $recentTopics = $user->recentViews()
            ->whereNotNull('topic_id')
            ->with('topic')
            ->latest('viewed_at')
            ->limit(3)
            ->get();

        return view('ir-assist.dashboard', [
            'active' => 'dashboard',
            'recentCases' => $recentCases,
            'recentTopics' => $recentTopics,
            'topics' => \App\Models\Topic::withCount('cases')->orderByDesc('cases_count')->limit(5)->get(),
        ]);
    }
}
