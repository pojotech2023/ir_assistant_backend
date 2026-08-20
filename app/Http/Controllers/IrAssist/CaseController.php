<?php

namespace App\Http\Controllers\IrAssist;

use App\Http\Controllers\Controller;
use App\Models\CourtCase;
use App\Models\RecentView;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CaseController extends Controller
{
    public function search(Request $request): View
    {
        $query = CourtCase::query()->with('topics');

        if ($keyword = $request->query('q')) {
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('summary', 'like', "%{$keyword}%");
            });
        }

        if ($topicIds = $request->query('topics')) {
            $topicIds = is_array($topicIds) ? $topicIds : [$topicIds];
            $query->whereHas('topics', fn ($q) => $q->whereIn('topics.id', $topicIds));
        } elseif ($topicId = $request->query('topic')) {
            $query->whereHas('topics', fn ($q) => $q->where('topics.id', $topicId));
        }

        if ($industry = $request->query('industry')) {
            $query->where('industry', $industry);
        }

        if ($court = $request->query('court')) {
            $query->where('court', $court);
        }

        if ($from = $request->query('date_from')) {
            $query->whereDate('award_date', '>=', $from);
        }

        if ($to = $request->query('date_to')) {
            $query->whereDate('award_date', '<=', $to);
        }

        $cases = $query->latest('award_date')->paginate(10)->withQueryString();
        $favouritedCaseIds = Auth::user()->favourites()->whereNotNull('case_id')->pluck('case_id')->toArray();

        return view('ir-assist.search-results', [
            'active' => 'search',
            'cases' => $cases,
            'topics' => Topic::orderBy('title')->get(),
            'industries' => CourtCase::whereNotNull('industry')->distinct()->pluck('industry'),
            'courts' => CourtCase::whereNotNull('court')->distinct()->pluck('court'),
            'favouritedCaseIds' => $favouritedCaseIds,
        ]);
    }

    public function show(CourtCase $case): View
    {
        $case->load('topics');

        $user = Auth::user();

        RecentView::create([
            'user_id' => $user->id,
            'case_id' => $case->id,
            'viewed_at' => now(),
        ]);

        $isFavourited = $user->favourites()->where('case_id', $case->id)->exists();

        $relatedCases = CourtCase::whereHas('topics', function ($q) use ($case) {
            $q->whereIn('topics.id', $case->topics->pluck('id'));
        })->where('id', '!=', $case->id)->limit(2)->get();

        return view('ir-assist.case-detail', [
            'active' => 'search',
            'case' => $case,
            'isFavourited' => $isFavourited,
            'relatedCases' => $relatedCases,
        ]);
    }
}
