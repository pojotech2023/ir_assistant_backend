<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourtCase;
use App\Models\Topic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CaseController extends Controller
{
    public function index(Request $request): View
    {
        $query = CourtCase::query();

        if ($keyword = $request->query('q')) {
            $query->where('title', 'like', "%{$keyword}%");
        }

        return view('admin.cases.index', [
            'active' => 'cases',
            'cases' => $query->latest('award_date')->paginate(15)->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('admin.cases.create', [
            'active' => 'cases',
            'topics' => Topic::orderBy('title')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $topicIds = $data['topics'] ?? [];
        unset($data['topics']);

        $case = CourtCase::create($data);
        $case->topics()->sync($topicIds);

        return redirect()->route('admin.cases')->with('status', 'Case created.');
    }

    public function edit(CourtCase $case): View
    {
        return view('admin.cases.edit', [
            'active' => 'cases',
            'case' => $case->load('topics'),
            'topics' => Topic::orderBy('title')->get(),
        ]);
    }

    public function update(Request $request, CourtCase $case): RedirectResponse
    {
        $data = $this->validated($request);
        $topicIds = $data['topics'] ?? [];
        unset($data['topics']);

        $case->update($data);
        $case->topics()->sync($topicIds);

        return redirect()->route('admin.cases')->with('status', 'Case updated.');
    }

    public function destroy(CourtCase $case): RedirectResponse
    {
        $case->delete();

        return back()->with('status', 'Case deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'case_no' => ['nullable', 'string', 'max:255'],
            'court' => ['nullable', 'string', 'max:255'],
            'award_date' => ['nullable', 'date'],
            'industry' => ['nullable', 'string', 'max:255'],
            'employment_type' => ['nullable', 'string', 'max:255'],
            'outcome' => ['nullable', 'string', 'max:255'],
            'summary' => ['nullable', 'string'],
            'facts' => ['nullable', 'string'],
            'issues' => ['nullable', 'string'],
            'decision' => ['nullable', 'string'],
            'principles' => ['nullable', 'string'],
            'topics' => ['nullable', 'array'],
            'topics.*' => ['exists:topics,id'],
        ]);
    }
}
