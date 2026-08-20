<?php

namespace App\Http\Controllers\IrAssist;

use App\Http\Controllers\Controller;
use App\Models\Topic;
use App\Models\CourtCase;
use App\Models\RecentView;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class TopicController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $favouritedTopicIds = $user->favourites()->whereNotNull('topic_id')->pluck('topic_id')->toArray();

        return view('ir-assist.topics.index', [
            'active' => 'topics',
            'topics' => Topic::withCount('cases')->orderBy('title')->get(),
            'favouritedTopicIds' => $favouritedTopicIds,
        ]);
    }

    public function show(Topic $topic, Request $request): View
    {
        $user = Auth::user();

        // Record recent view for this topic
        RecentView::create([
            'user_id' => $user->id,
            'topic_id' => $topic->id,
            'viewed_at' => now(),
        ]);

        $query = $topic->cases()->with('topics');

        // Scoped Filters
        if ($keyword = $request->query('q')) {
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                  ->orWhere('summary', 'like', "%{$keyword}%");
            });
        }

        if ($from = $request->query('date_from')) {
            $query->whereDate('award_date', '>=', $from);
        }

        if ($to = $request->query('date_to')) {
            $query->whereDate('award_date', '<=', $to);
        }

        if ($industry = $request->query('industry')) {
            $query->where('industry', $industry);
        }

        if ($court = $request->query('court')) {
            $query->where('court', $court);
        }

        $cases = $query->latest('award_date')->paginate(10)->withQueryString();

        // Get filter options (globally or within topic? Let's get them from all cases for better experience, or filtered)
        $industries = CourtCase::whereNotNull('industry')->distinct()->pluck('industry');
        $courts = CourtCase::whereNotNull('court')->distinct()->pluck('court');

        $favouritedCaseIds = $user->favourites()->whereNotNull('case_id')->pluck('case_id')->toArray();
        $isTopicFavourited = $user->favourites()->where('topic_id', $topic->id)->exists();

        return view('ir-assist.topics.show', [
            'active' => 'topics',
            'topic' => $topic,
            'cases' => $cases,
            'industries' => $industries,
            'courts' => $courts,
            'favouritedCaseIds' => $favouritedCaseIds,
            'isTopicFavourited' => $isTopicFavourited,
        ]);
    }

    public function toggleFavourite(Topic $topic): RedirectResponse
    {
        $user = Auth::user();
        $favourite = $user->favourites()->where('topic_id', $topic->id)->first();

        if ($favourite) {
            $favourite->delete();
        } else {
            $user->favourites()->create(['topic_id' => $topic->id]);
        }

        return back();
    }
}
