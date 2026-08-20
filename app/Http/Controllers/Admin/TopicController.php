<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Topic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

use Illuminate\Support\Facades\Storage;

class TopicController extends Controller
{
    public function index(): View
    {
        return view('admin.topics.index', [
            'active' => 'topics',
            'topics' => Topic::withCount('cases')->orderBy('title')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.topics.create', ['active' => 'topics']);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = Str::slug($data['title']);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('topics', 'public');
        }

        Topic::create($data);

        return redirect()->route('admin.topics')->with('status', 'Topic created.');
    }

    public function edit(Topic $topic): View
    {
        return view('admin.topics.edit', ['active' => 'topics', 'topic' => $topic]);
    }

    public function update(Request $request, Topic $topic): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = Str::slug($data['title']);

        if ($request->hasFile('image')) {
            if ($topic->image_path) {
                Storage::disk('public')->delete($topic->image_path);
            }
            $data['image_path'] = $request->file('image')->store('topics', 'public');
        }

        $topic->update($data);

        return redirect()->route('admin.topics')->with('status', 'Topic updated.');
    }

    public function destroy(Topic $topic): RedirectResponse
    {
        if ($topic->image_path) {
            Storage::disk('public')->delete($topic->image_path);
        }
        $topic->delete();

        return back()->with('status', 'Topic deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:5120'], // 5MB limit
        ]);
    }
}
