<?php

namespace App\Http\Controllers\IrAssist;

use App\Http\Controllers\Controller;
use App\Models\CourtCase;
use Illuminate\View\View;

class KeyPrincipleController extends Controller
{
    public function index(): View
    {
        $cases = CourtCase::whereNotNull('principles')->orderByDesc('award_date')->get();

        return view('ir-assist.placeholder-collection', [
            'active' => 'key-principles',
            'title' => 'Key Principles',
            'items' => $cases,
            'itemRouteName' => 'ir-assist.case-detail',
            'itemRouteParam' => fn (CourtCase $case) => ['case' => $case->id],
            'itemLabel' => fn (CourtCase $case) => $case->title,
            'itemSub' => fn (CourtCase $case) => \Illuminate\Support\Str::limit(strip_tags($case->principles), 90),
        ]);
    }
}
