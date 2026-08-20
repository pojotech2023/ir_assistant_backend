<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin - IR Assist')</title>
    @vite(['resources/css/ir-assist.css'])
</head>
<body class="ira-shell antialiased">

    <div class="flex min-h-screen">
        @include('admin.partials.sidebar', ['active' => $active ?? ''])

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="ira-topbar">
                <div>
                    @hasSection('page-title')
                        <h1 class="text-lg font-semibold text-ira-ink">@yield('page-title')</h1>
                        @hasSection('page-subtitle')
                            <p class="ira-panel-subtitle">@yield('page-subtitle')</p>
                        @endif
                    @endif
                </div>
                <div class="flex items-center gap-2">
                    <span class="ira-avatar">{{ substr(auth('admin')->user()->name ?? 'A', 0, 1) }}</span>
                    <span class="hidden text-sm font-medium text-ira-ink md:inline">{{ auth('admin')->user()->name ?? 'Admin' }}</span>
                </div>
            </header>

            <main class="flex-1 p-6">
                @if (session('status'))
                    <div class="mb-4 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('status') }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>

</body>
</html>
