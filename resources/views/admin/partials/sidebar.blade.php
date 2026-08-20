@php
    $active = $active ?? '';
    $navItems = [
        ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'grid'],
        ['key' => 'users', 'label' => 'Users Management', 'icon' => 'users'],
        ['key' => 'cases', 'label' => 'Case Management', 'icon' => 'file'],
        ['key' => 'topics', 'label' => 'Topics Management', 'icon' => 'layers'],
        ['key' => 'templates', 'label' => 'Template Management', 'icon' => 'template'],
        ['key' => 'pricing-plans', 'label' => 'Pricing Management', 'icon' => 'tag'],
        ['key' => 'ai-settings', 'label' => 'AI Assistant Management', 'icon' => 'bot'],
    ];
    $icons = [
        'grid' => 'M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z',
        'users' => 'M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2M11 3a4 4 0 1 1 0 8 4 4 0 0 1 0-8ZM23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75',
        'file' => 'M6 3h8l4 4v14H6zM14 3v4h4',
        'layers' => 'M12 3 2 8l10 5 10-5-10-5ZM2 14l10 5 10-5M2 11l10 5 10-5',
        'template' => 'M4 4h16v6H4zM4 14h7v6H4zM13 14h7v6h-7z',
        'tag' => 'M20 12 12 20l-8-8 8-8h8v8Z M15.5 8.5h.01',
        'bot' => 'M12 8V4M8 12v0a4 4 0 0 1 8 0v4a4 4 0 0 1-8 0v-4ZM4 12h2M18 12h2',
    ];
@endphp

<aside class="ira-sidebar">
    <div class="flex items-center gap-2 px-5 py-5">
        <span class="ira-logo-mark bg-ira-blue">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4"><path d="M12 3v18M5 8l-3 5a4 4 0 0 0 8 0l-3-5M19 8l-3 5a4 4 0 0 0 8 0l-3-5M5 8h4M15 8h4M9 3h6" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </span>
        <span class="text-sm font-bold text-white">
            IR Assist
            <span class="block text-[10px] font-normal text-white/50">Admin Panel</span>
        </span>
    </div>

    <nav class="flex-1 overflow-y-auto py-2">
        @foreach ($navItems as $item)
            <a href="{{ route('admin.' . $item['key']) }}" class="ira-nav-link {{ $active === $item['key'] ? 'is-active' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4 shrink-0"><path d="{{ $icons[$item['icon']] }}" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="ira-divider border-white/10 p-3">
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="ira-nav-link w-full text-left">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4 shrink-0"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span>Log Out</span>
            </button>
        </form>
    </div>
</aside>
