<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AiSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AiAssistantSettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.ai-settings.edit', [
            'active' => 'ai-settings',
            'settings' => AiSetting::current(),
            'configured' => (bool) config('services.anthropic.api_key'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'system_prompt' => ['nullable', 'string'],
            'model' => ['required', 'string', 'max:255'],
            'temperature' => ['required', 'numeric', 'min:0', 'max:1'],
        ]);

        AiSetting::current()->update($data);

        return back()->with('status', 'AI Assistant settings updated.');
    }
}
