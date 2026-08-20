@php
    $active = $active ?? '';
    $navItems = [
        ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'grid'],
        ['key' => 'ai-assistant', 'label' => 'AI Assistant', 'icon' => 'bot', 'badge' => 'New'],
        ['key' => 'search', 'label' => 'Search Awards', 'icon' => 'search'],
        ['key' => 'key-principles', 'label' => 'Key Principles', 'icon' => 'book'],
        ['key' => 'topics', 'label' => 'Topics', 'icon' => 'layers'],
        ['key' => 'templates', 'label' => 'Template Library', 'icon' => 'file', 'badge' => 'New'],
        ['key' => 'favourites', 'label' => 'Favourites', 'icon' => 'star'],
        ['key' => 'recent', 'label' => 'Recent Viewed', 'icon' => 'clock'],
        ['key' => 'tools', 'label' => 'Tools', 'icon' => 'tool'],
    ];
    $navItemsBottom = [
        ['key' => 'profile', 'label' => 'Profile Settings', 'icon' => 'settings'],
        ['key' => 'updates', 'label' => 'Updates', 'icon' => 'bell'],
        ['key' => 'help', 'label' => 'Help & Support', 'icon' => 'help'],
    ];
    $icons = [
        'grid' => 'M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z',
        'bot' => 'M12 8V4M8 12v0a4 4 0 0 1 8 0v4a4 4 0 0 1-8 0v-4ZM4 12h2M18 12h2',
        'search' => 'M11 4a7 7 0 1 0 0 14 7 7 0 0 0 0-14ZM21 21l-4.3-4.3',
        'book' => 'M4 4h11a3 3 0 0 1 3 3v13H7a3 3 0 0 1-3-3V4Z',
        'layers' => 'M12 3 2 8l10 5 10-5-10-5ZM2 14l10 5 10-5M2 11l10 5 10-5',
        'file' => 'M6 3h8l4 4v14H6zM14 3v4h4',
        'star' => 'M12 3.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8-5.2-2.8-5.2 2.8 1-5.8-4.3-4.1 5.9-.9Z',
        'clock' => 'M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18ZM12 7v5l3 3',
        'tool' => 'M14.7 6.3a4 4 0 0 1-5.4 5.4L4 17v3h3l5.3-5.3a4 4 0 0 1 5.4-5.4L14.7 6.3Z',
        'settings' => 'M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.1a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6',
        'bell' => 'M18 8a6 6 0 1 0-12 0c0 7-3 9-3 9h18s-3-2-3-9ZM13.7 21a2 2 0 0 1-3.4 0',
        'help' => 'M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18ZM9.5 9a2.5 2.5 0 0 1 5 0c0 1.7-2.5 2-2.5 3.5M12 17h.01',
    ];
@endphp

<aside class="ira-sidebar">
    <div class="flex items-center gap-2 px-5 py-5">
        <span class="ira-logo-mark bg-ira-blue">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4"><path d="M12 3v18M5 8l-3 5a4 4 0 0 0 8 0l-3-5M19 8l-3 5a4 4 0 0 0 8 0l-3-5M5 8h4M15 8h4M9 3h6" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </span>
        <span class="text-sm font-bold text-white">
            IR Assist
            <span class="block text-[10px] font-normal text-white/50">Industrial Relations Assistant</span>
        </span>
    </div>

    <nav class="flex-1 overflow-y-auto py-2">
        @foreach ($navItems as $item)
            <a href="{{ route('ir-assist.' . $item['key']) }}" class="ira-nav-link {{ $active === $item['key'] ? 'is-active' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4 shrink-0"><path d="{{ $icons[$item['icon']] }}" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span>{{ $item['label'] }}</span>
                @isset($item['badge'])
                    <span class="ira-nav-badge">{{ $item['badge'] }}</span>
                @endisset
            </a>
        @endforeach
    </nav>

    <div class="ira-divider border-white/10 px-3 py-2">
        @foreach ($navItemsBottom as $item)
            <a href="{{ route('ir-assist.' . $item['key']) }}" class="ira-nav-link {{ $active === $item['key'] ? 'is-active' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4 shrink-0"><path d="{{ $icons[$item['icon']] }}" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
    </div>
</aside>
