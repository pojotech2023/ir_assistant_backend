<?php

namespace App\Http\Controllers\IrAssist;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RecentViewController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $recentCases = $user->recentViews()
            ->whereNotNull('case_id')
            ->with('courtCase.topics')
            ->latest('viewed_at')
            ->limit(30)
            ->get();

        $recentTopics = $user->recentViews()
            ->whereNotNull('topic_id')
            ->with('topic')
            ->latest('viewed_at')
            ->limit(30)
            ->get();

        return view('ir-assist.recent.index', [
            'active' => 'recent',
            'recentCases' => $recentCases,
            'recentTopics' => $recentTopics,
        ]);
    }
}
