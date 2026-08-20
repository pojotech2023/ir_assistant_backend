<?php

namespace App\Http\Controllers\IrAssist;

use App\Http\Controllers\Controller;
use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TemplateController extends Controller
{
    public function index(Request $request): View
    {
        $query = Template::query();

        if ($keyword = $request->query('q')) {
            $query->where('title', 'like', "%{$keyword}%");
        }

        if ($category = $request->query('category')) {
            $query->where('category', $category);
        }

        return view('ir-assist.template-library', [
            'active' => 'templates',
            'templates' => $query->orderBy('title')->get(),
            'categories' => Template::whereNotNull('category')->distinct()->pluck('category'),
        ]);
    }

    public function download(Template $template): Response
    {
        abort_unless($template->file_path && Storage::disk('public')->exists($template->file_path), 404);

        return Storage::disk('public')->download($template->file_path, $template->title);
    }
}
