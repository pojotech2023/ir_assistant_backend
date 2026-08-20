<?php

namespace App\Http\Controllers\IrAssist;

use App\Http\Controllers\Controller;
use App\Models\CourtCase;
use App\Models\Topic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class FavouriteController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $favouritedCases = $user->favourites()->whereNotNull('case_id')->with('courtCase.topics')->latest()->get();
        $favouritedTopics = $user->favourites()->whereNotNull('topic_id')->with('topic')->latest()->get();

        return view('ir-assist.favourites.index', [
            'active' => 'favourites',
            'favouritedCases' => $favouritedCases,
            'favouritedTopics' => $favouritedTopics,
        ]);
    }

    public function toggle(CourtCase $case): RedirectResponse
    {
        $user = Auth::user();
        $favourite = $user->favourites()->where('case_id', $case->id)->first();

        if ($favourite) {
            $favourite->delete();
        } else {
            $user->favourites()->create(['case_id' => $case->id]);
        }

        return back();
    }
}
