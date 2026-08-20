<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Template;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TemplateController extends Controller
{
    public function index(): View
    {
        return view('admin.templates.index', [
            'active' => 'templates',
            'templates' => Template::latest()->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.templates.create', ['active' => 'templates']);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        unset($data['file']);

        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('templates', 'public');
        }

        Template::create($data);

        return redirect()->route('admin.templates')->with('status', 'Template created.');
    }

    public function edit(Template $template): View
    {
        return view('admin.templates.edit', ['active' => 'templates', 'template' => $template]);
    }

    public function update(Request $request, Template $template): RedirectResponse
    {
        $data = $this->validated($request);
        unset($data['file']);

        if ($request->hasFile('file')) {
            if ($template->file_path) {
                Storage::disk('public')->delete($template->file_path);
            }
            $data['file_path'] = $request->file('file')->store('templates', 'public');
        }

        $template->update($data);

        return redirect()->route('admin.templates')->with('status', 'Template updated.');
    }

    public function destroy(Template $template): RedirectResponse
    {
        if ($template->file_path) {
            Storage::disk('public')->delete($template->file_path);
        }

        $template->delete();

        return back()->with('status', 'Template deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'file' => ['nullable', 'file', 'max:10240'],
        ]);
    }
}
