<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TaskFlow')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f6f7fb] text-slate-900 min-h-screen antialiased">
    @auth
        <header class="bg-white/95 backdrop-blur-xs border-b border-slate-200/90 sticky top-0 z-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-14 flex items-center justify-between gap-4">
                <div class="flex items-center gap-5">
                    <a href="{{ route('projects.index') }}" class="flex items-center gap-2.5 font-semibold text-slate-900">
                        <span class="w-7 h-7 rounded-lg bg-violet-600 text-white text-xs font-bold flex items-center justify-center shadow-2xs">
                            TF
                        </span>
                        <span class="tracking-tight">TaskFlow</span>
                    </a>

                    <nav class="flex items-center gap-1 text-xs">
                        <a href="{{ route('projects.index') }}"
                           class="px-3 py-1.5 rounded-md transition {{ request()->routeIs('projects.index') ? 'bg-violet-50 text-violet-700 font-medium' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                            Projets
                        </a>
                        @yield('extra_nav')
                    </nav>
                </div>

                <div class="flex items-center gap-3 text-xs">
                    <span class="text-slate-600 font-medium hidden sm:inline">{{ auth()->user()->name ?? auth()->user()->email }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="px-3 py-1.5 rounded-md border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 hover:border-slate-300 transition cursor-pointer">
                            Déconnexion
                        </button>
                    </form>
                </div>
            </div>
        </header>
    @endauth

    <main>
        @if (session('status'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium px-4 py-2.5 rounded-lg">
                    {{ session('status') }}
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                <div class="bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium px-4 py-2.5 rounded-lg">
                    {{ $errors->first() }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>