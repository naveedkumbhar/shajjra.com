@php
    $navItems = [
        ['route' => 'users.directory', 'label' => 'Directory'],
        ['route' => 'articles.index',  'label' => 'Essays', 'cta' => 'essay'],
        ['route' => 'tasbeeh.index',   'label' => 'Tasbeeh', 'cta' => 'tasbeeh'],
        ['route' => 'memorials.index', 'label' => 'Memorials', 'cta' => 'memorial'],
        ['route' => 'landing.shajra-nasab', 'label' => 'Shajra Nasab'],
        ['route' => 'certificate.index', 'label' => 'Certificate', 'cta' => 'cert'],
        ['route' => 'family-tree-template', 'label' => 'Templates'],
        ['route' => 'users.search',    'label' => __('app.search_your_family')],
        ['route' => 'contact',         'label' => 'Contact'],
    ];
    $ctaMeta = [
        'tasbeeh'  => ['icon' => '📿', 'ar' => 'تسبیح', 'live' => true,  'mobile' => ' · Durood Counter', 'aria' => 'Open the online Tasbeeh counter'],
        'memorial' => ['icon' => '🌸', 'ar' => 'یادِ رفتگاں', 'live' => false, 'mobile' => ' · Living Memorials', 'aria' => 'Living Memorials and Isal-e-Sawab'],
        'cert'     => ['icon' => '📜', 'ar' => 'سند',    'live' => false, 'mobile' => ' · Lineage Certificate', 'aria' => 'Create your lineage certificate'],
        'essay'    => ['icon' => '📖', 'ar' => 'مضامین', 'live' => false, 'mobile' => ' · Articles & Guides', 'aria' => 'Read genealogy essays'],
    ];
    $currentRoute = request()->route() ? request()->route()->getName() : null;
@endphp

<style>
    .tasbeeh-cta {
        position: relative; display: inline-flex; align-items: center; gap: 6px; overflow: hidden;
        padding: 6px 12px; border-radius: 999px; white-space: nowrap; flex: 0 0 auto; min-width: max-content;
        font-weight: 800; font-size: 13px; color: #0a1730 !important; text-decoration: none;
        background: linear-gradient(135deg, #f5d676 0%, #d4a62a 50%, #f5d676 100%);
        background-size: 200% 200%;
        box-shadow: 0 0 0 1px rgba(255,236,170,.7), 0 3px 14px -2px rgba(212,166,42,.55);
        animation: tasbeehGlow 2.4s ease-in-out infinite, tasbeehGradient 6s ease infinite;
        transition: transform .15s ease, box-shadow .15s ease;
    }
    .tasbeeh-cta:hover { transform: translateY(-1px) scale(1.03); }
    .tasbeeh-cta::after { /* moving shine */
        content: ""; position: absolute; top: 0; bottom: 0; width: 40%; left: -60%;
        background: linear-gradient(100deg, transparent, rgba(255,255,255,.75), transparent);
        transform: skewX(-20deg); animation: tasbeehShine 3s ease-in-out infinite;
    }
    .tasbeeh-cta-icon { font-size: 14px; display: inline-block; animation: tasbeehSwing 2.4s ease-in-out infinite; transform-origin: top center; }
    .tasbeeh-cta-ar { font-family: 'Noto Nastaliq Urdu', 'Amiri', serif; font-size: 13px; line-height: 1; }
    .tasbeeh-cta-live {
        display: inline-flex; align-items: center; gap: 4px; padding: 2px 6px; border-radius: 999px;
        background: #0a1730; color: #fff; font-size: 9px; letter-spacing: .1em; font-weight: 800;
    }
    .nav-pill-btn {
        display: inline-flex; align-items: center; gap: 5px; padding: 6px 12px; border-radius: 999px;
        white-space: nowrap; flex: 0 0 auto; font-size: 13px; font-weight: 600;
        color: #f8f5ec; background: rgba(255,255,255,.06);
        border: 1px solid rgba(212,175,55,.28); text-decoration: none;
        transition: all .18s ease; cursor: pointer;
    }
    .nav-pill-btn:hover, .nav-pill-btn.active {
        background: rgba(212,175,55,.16); border-color: rgba(245,214,118,.7); color: #f5d676;
        transform: translateY(-1px);
    }
    .nav-dropdown-panel {
        position: absolute; top: calc(100% + 10px); left: 0; min-width: 240px;
        background: #0b1933; border: 1px solid rgba(212,175,55,.35); border-radius: 12px;
        padding: 6px; box-shadow: 0 18px 40px -10px rgba(0,0,0,.65); z-index: 60;
    }
    .nav-dropdown-item {
        display: flex; align-items: center; gap: 10px; padding: 9px 12px; border-radius: 8px;
        color: #f8f5ec; font-size: 13px; font-weight: 500; text-decoration: none; transition: all .15s ease;
    }
    .nav-dropdown-item:hover, .nav-dropdown-item.active {
        background: rgba(212,175,55,.15); color: #f5d676;
    }
    @media (max-width: 1439px) {
        .tasbeeh-cta:not(.tasbeeh-cta-block) .tasbeeh-cta-ar { display: none; }
    }
    .tasbeeh-cta-live i { width: 6px; height: 6px; border-radius: 50%; background: #22c55e; animation: tasbeehDot 1.2s ease-in-out infinite; }
    .tasbeeh-cta-block { display: flex; justify-content: center; margin: 8px 0; padding: 12px 14px; }
    @keyframes tasbeehGlow { 0%,100% { box-shadow: 0 0 0 1px rgba(255,236,170,.7), 0 4px 14px -2px rgba(212,166,42,.5); } 50% { box-shadow: 0 0 0 4px rgba(245,214,118,.25), 0 6px 26px 0 rgba(245,214,118,.85); } }
    @keyframes tasbeehGradient { 0%,100% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } }
    @keyframes tasbeehShine { 0%, 55% { left: -60%; } 100% { left: 130%; } }
    @keyframes tasbeehSwing { 0%,100% { transform: rotate(-12deg); } 50% { transform: rotate(12deg); } }
    @keyframes tasbeehDot { 0%,100% { opacity: 1; transform: scale(1); } 50% { opacity: .35; transform: scale(.7); } }
    .tasbeeh-cta-text { flex: 0 0 auto; }
    /* Colour variants (tasbeeh = default gold) */
    .tasbeeh-cta.cta-memorial {
        color: #fff !important;
        background: linear-gradient(135deg, #059669 0%, #047857 50%, #10b981 100%); background-size: 200% 200%;
        animation: ctaGlowMemorial 2.9s ease-in-out infinite, tasbeehGradient 6s ease infinite;
    }
    .tasbeeh-cta.cta-memorial .tasbeeh-cta-icon { animation: ctaBob 2.6s ease-in-out infinite; transform-origin: center; }
    @keyframes ctaGlowMemorial { 0%,100% { box-shadow: 0 0 0 1px rgba(110,231,183,.7), 0 4px 14px -2px rgba(4,120,87,.5); } 50% { box-shadow: 0 0 0 4px rgba(16,185,129,.22), 0 6px 24px 0 rgba(16,185,129,.7); } }
    .tasbeeh-cta.cta-cert {
        color: #fff !important;
        background: linear-gradient(135deg, #34d399 0%, #059669 50%, #34d399 100%); background-size: 200% 200%;
        animation: ctaGlowCert 2.8s ease-in-out infinite, tasbeehGradient 6s ease infinite;
    }
    .tasbeeh-cta.cta-essay {
        color: #0a1730 !important;
        background: linear-gradient(135deg, #fff7e0 0%, #f0e2b6 50%, #fff7e0 100%); background-size: 200% 200%;
        animation: ctaGlowEssay 3.2s ease-in-out infinite, tasbeehGradient 7s ease infinite;
    }
    .tasbeeh-cta.cta-cert .tasbeeh-cta-icon, .tasbeeh-cta.cta-essay .tasbeeh-cta-icon { animation: ctaBob 2.6s ease-in-out infinite; transform-origin: center; }
    @keyframes ctaBob { 0%,100% { transform: translateY(0) rotate(-4deg); } 50% { transform: translateY(-2px) rotate(4deg); } }
    @keyframes ctaGlowCert { 0%,100% { box-shadow: 0 0 0 1px rgba(110,231,183,.7), 0 4px 14px -2px rgba(5,150,105,.5); } 50% { box-shadow: 0 0 0 4px rgba(52,211,153,.22), 0 6px 24px 0 rgba(52,211,153,.7); } }
    @keyframes ctaGlowEssay { 0%,100% { box-shadow: 0 0 0 1px rgba(255,247,224,.7), 0 4px 14px -2px rgba(240,226,182,.4); } 50% { box-shadow: 0 0 0 4px rgba(255,247,224,.2), 0 6px 22px 0 rgba(255,247,224,.6); } }
    @media (max-width: 1279px) {
        .tasbeeh-cta:not(.tasbeeh-cta-block) { padding: 7px 11px; gap: 6px; }
        .tasbeeh-cta:not(.tasbeeh-cta-block) .tasbeeh-cta-ar { display: none; }
        .tasbeeh-cta:not(.tasbeeh-cta-block) .tasbeeh-cta-live { font-size: 0; padding: 0; background: none; }
    }
    @media (prefers-reduced-motion: reduce) { .tasbeeh-cta, .tasbeeh-cta::after, .tasbeeh-cta-icon, .tasbeeh-cta-live i { animation: none !important; } }
</style>

<header x-data="{ open: false, userMenu: false, archiveOpen: false }"
        class="sticky top-0 z-40 bg-navy-gradient text-ivory-50 shadow-[0_4px_24px_-12px_rgb(10_23_48_/_0.45)] ring-1 ring-gold-500/20">
    {{-- Top gold hairline --}}
    <div class="h-[3px] bg-gradient-to-r from-gold-500 via-gold-300 to-gold-500"></div>

    <div class="container-page">
        <div class="flex h-20 items-center justify-between gap-2">
            {{-- Crest / brand --}}
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 group shrink-0">
                <span class="grid h-10 w-10 place-items-center rounded-sm bg-gold-500 text-navy-950 ring-2 ring-gold-300/60 transition group-hover:bg-gold-400">
                    <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v3m0 0v12m0-12H8m4 0h4m-4 12H6m6 0h6m-9-6h6m-3-3v3m0 3v3"/>
                    </svg>
                </span>
                <span class="flex flex-col leading-none">
                    <span class="font-display text-xl font-bold tracking-tight text-ivory-50">{{ config('app.name', 'Shajjra') }}</span>
                    <span class="mt-0.5 text-[9px] font-sans uppercase tracking-[0.28em] text-gold-300/90">Family Archive</span>
                </span>
            </a>

            {{-- Desktop nav: unified, synchronized single-row --}}
            <nav class="hidden lg:flex items-center gap-1.5 min-w-0">
                {{-- Interactive Archive Dropdown --}}
                @php
                    $archiveRoutes = ['users.directory', 'landing.shajra-nasab', 'family-tree-template', 'users.search', 'resting-places.list', 'resting-places.index', 'backups.index', 'cemeteries.index'];
                    $archiveActive = in_array($currentRoute, $archiveRoutes, true);
                @endphp
                <div class="relative" @click.outside="archiveOpen = false">
                    <button type="button" @click="archiveOpen = !archiveOpen"
                            class="nav-pill-btn {{ $archiveActive ? 'active' : '' }}"
                            aria-expanded="false" aria-haspopup="true">
                        <span>🏛️</span>
                        <span>Archive</span>
                        <svg class="h-3.5 w-3.5 transition-transform" :class="archiveOpen ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <div x-show="archiveOpen" x-cloak x-transition.origin.top.left class="nav-dropdown-panel">
                        <a href="{{ route('users.directory') }}" class="nav-dropdown-item {{ $currentRoute === 'users.directory' ? 'active' : '' }}"><span>👥</span><span>Family Directory</span></a>
                        <a href="{{ route('landing.shajra-nasab') }}" class="nav-dropdown-item {{ $currentRoute === 'landing.shajra-nasab' ? 'active' : '' }}"><span>🌳</span><span>Shajra Nasab</span></a>
                        <a href="{{ route('users.search') }}" class="nav-dropdown-item {{ $currentRoute === 'users.search' ? 'active' : '' }}"><span>🔍</span><span>{{ __('app.search_your_family') }}</span></a>
                        <a href="{{ route('family-tree-template') }}" class="nav-dropdown-item {{ $currentRoute === 'family-tree-template' ? 'active' : '' }}"><span>📄</span><span>Family Tree Templates</span></a>
                        @if (Auth::user() && Auth::user()->is_super_admin == 1)
                            <div class="my-1 h-px bg-gold-500/20"></div>
                            <a href="{{ route('resting-places.index') }}" class="nav-dropdown-item {{ str_starts_with($currentRoute ?? '', 'resting-places.') ? 'active' : '' }}"><span>📍</span><span>Resting Places (Admin)</span></a>
                            <a href="{{ route('cemeteries.index') }}" class="nav-dropdown-item {{ str_starts_with($currentRoute ?? '', 'cemeteries.') ? 'active' : '' }}"><span>🪦</span><span>Cemeteries</span></a>
                            <a href="{{ route('backups.index') }}" class="nav-dropdown-item {{ $currentRoute === 'backups.index' ? 'active' : '' }}"><span>💾</span><span>Backups</span></a>
                        @else
                            <a href="{{ route('resting-places.list') }}" class="nav-dropdown-item {{ $currentRoute === 'resting-places.list' ? 'active' : '' }}"><span>📍</span><span>Resting Places</span></a>
                        @endif
                    </div>
                </div>

                {{-- 4 Synchronized Interactive Feature Pills --}}
                @foreach ($navItems as $item)
                    @if (!empty($item['cta']))
                        @php $m = $ctaMeta[$item['cta']]; @endphp
                        <a href="{{ route($item['route']) }}" class="tasbeeh-cta cta-{{ $item['cta'] }}" aria-label="{{ $m['aria'] }}">
                            @if ($m['live'])<span class="tasbeeh-cta-live"><i></i>LIVE</span>@endif
                            <span class="tasbeeh-cta-icon" aria-hidden="true">{{ $m['icon'] }}</span>
                            <span class="tasbeeh-cta-text">{{ $item['label'] }}</span>
                            @if ($item['cta'] === 'tasbeeh')
                                <span id="nav-tasbeeh-live-count" class="hidden xl:inline-block text-[10px] font-bold bg-[#0a1730]/15 px-1.5 py-0.5 rounded-full tabular-nums" style="display:none;"></span>
                            @endif
                            <span class="tasbeeh-cta-ar" lang="ur" dir="rtl">{{ $m['ar'] }}</span>
                        </a>
                    @endif
                @endforeach

                {{-- Direct Contact Pill --}}
                <a href="{{ route('contact') }}" class="nav-pill-btn {{ $currentRoute === 'contact' ? 'active' : '' }}">
                    <span>✉️</span>
                    <span>Contact</span>
                </a>
            </nav>

            {{-- Right side --}}
            <div class="flex items-center gap-2 shrink-0">
                {{-- Theme toggle --}}
                <button
                    type="button"
                    x-data="{ get dark() { return document.documentElement.classList.contains('dark') } }"
                    @click="const isDark = document.documentElement.classList.toggle('dark'); localStorage.setItem('theme', isDark ? 'dark' : 'light')"
                    class="grid h-10 w-10 place-items-center rounded-sm text-gold-300 hover:bg-navy-700/50 transition"
                    aria-label="Toggle dark mode"
                    title="Toggle theme">
                    <svg x-show="!dark" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                        <circle cx="12" cy="12" r="4"/>
                        <path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32 1.41-1.41"/>
                    </svg>
                    <svg x-show="dark" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
                    </svg>
                </button>

                @if (Auth::guest())
                    <a href="{{ route('login') }}" rel="nofollow" class="btn-gold hidden sm:inline-flex whitespace-nowrap shrink-0 !py-2 !px-3.5 !text-xs">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12H3m4-4-4 4 4 4m8-12v16"/></svg>
                        <span>Sign In</span>
                    </a>
                @else
                    <div class="relative hidden lg:block" x-data @click.outside="userMenu = false">
                        <button @click="userMenu = !userMenu" class="flex items-center gap-2 rounded-sm px-2.5 py-1.5 hover:bg-navy-700/50 transition">
                            <span class="grid h-9 w-9 place-items-center rounded-full bg-gold-500 text-sm font-display font-bold text-navy-950">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </span>
                            <span class="font-serif text-sm text-ivory-100 max-w-[8rem] truncate">{{ Auth::user()->name }}</span>
                            <svg class="h-4 w-4 text-gold-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
                        </button>
                        <div x-show="userMenu" x-cloak x-transition.origin.top.right
                             class="absolute right-0 mt-2 w-60 card p-1.5 animate-fade-in">
                            <a href="{{ route('profile') }}" class="block rounded-sm px-3 py-2 font-serif text-sm text-navy-800 hover:bg-gold-50 dark:text-ivory-100 dark:hover:bg-navy-800">{{ __('app.my_profile') }}</a>
                            @if (is_system_admin(auth()->user()))
                                <a href="{{ route('backups.index') }}" class="block rounded-sm px-3 py-2 font-serif text-sm text-navy-800 hover:bg-gold-50 dark:text-ivory-100 dark:hover:bg-navy-800">{{ __('backup.list') }}</a>
                            @endif
                            @if (Auth::user()->is_super_admin == 1)
                                <a href="{{ route('password.change') }}" class="block rounded-sm px-3 py-2 font-serif text-sm text-navy-800 hover:bg-gold-50 dark:text-ivory-100 dark:hover:bg-navy-800">{{ __('auth.change_password') }}</a>
                            @endif
                            <div class="my-1 h-px rule-gold"></div>
                            <a href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                               class="block rounded-sm px-3 py-2 font-serif text-sm text-red-700 hover:bg-red-50 dark:hover:bg-red-900/30">
                                Sign Out
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
                        </div>
                    </div>
                @endif

                {{-- Mobile toggle --}}
                <button @click="open = !open" type="button"
                        class="lg:hidden grid h-10 w-10 place-items-center rounded-sm text-gold-300 hover:bg-navy-700/50 transition"
                        aria-label="Toggle menu">
                    <svg x-show="!open" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg x-show="open" x-cloak class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" d="M6 6l12 12M6 18 18 6"/></svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div x-show="open" x-cloak x-transition.md-collapse class="lg:hidden border-t border-gold-500/20 bg-navy-gradient">
        <div class="container-page py-3 space-y-1">
            @foreach ($navItems as $item)
                @if (!empty($item['cta']))
                    @php $m = $ctaMeta[$item['cta']]; @endphp
                    <a href="{{ route($item['route']) }}" @click="open = false" class="tasbeeh-cta tasbeeh-cta-block cta-{{ $item['cta'] }}">
                        @if ($m['live'])<span class="tasbeeh-cta-live"><i></i>LIVE</span>@endif
                        <span class="tasbeeh-cta-icon" aria-hidden="true">{{ $m['icon'] }}</span>
                        <span class="tasbeeh-cta-text">{{ $item['label'] }}{{ $m['mobile'] }}</span>
                        <span class="tasbeeh-cta-ar" lang="ur" dir="rtl">{{ $m['ar'] }}</span>
                    </a>
                @else
                    <a href="{{ route($item['route']) }}" @click="open = false" class="block nav-link">{{ $item['label'] }}</a>
                @endif
            @endforeach
            @if (Auth::user() && Auth::user()->is_super_admin == 1)
                <a href="{{ route('backups.index') }}" @click="open = false" class="block nav-link">Backup</a>
                <a href="{{ route('resting-places.index') }}" @click="open = false" class="block nav-link">Resting Places</a>
                <a href="{{ route('cemeteries.index') }}" @click="open = false" class="block nav-link">Cemeteries</a>
            @elseif (!Auth::user())
                <a href="{{ route('resting-places.list') }}" @click="open = false" class="block nav-link">Resting Places</a>
            @endif
            <div class="my-2 h-px rule-gold"></div>
            @if (Auth::guest())
                <a href="{{ route('login') }}" rel="nofollow" @click="open = false" class="block btn-gold w-full">Sign In</a>
            @else
                <a href="{{ route('profile') }}" @click="open = false" class="block nav-link">{{ __('app.my_profile') }}</a>
                <a href="{{ route('logout') }}" @click="open = false"
                   onclick="event.preventDefault(); document.getElementById('logout-form-mobile').submit();"
                   class="block nav-link text-red-300">Sign Out</a>
                <form id="logout-form-mobile" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
            @endif
        </div>
    </div>
</header>
<script>
(function() {
    const el = document.getElementById('nav-tasbeeh-live-count');
    if (!el || typeof fetch !== 'function') return;
    fetch('{{ route("tasbeeh.stats") }}', { cache: 'no-store', headers: { 'Accept': 'application/json' } })
        .then(function(r) { return r.ok ? r.json() : null; })
        .then(function(d) {
            if (!d || typeof d.total_all !== 'number') return;
            const n = d.total_all;
            el.textContent = n >= 1000 ? (n / 1000).toFixed(1).replace(/\.0$/, '') + 'k' : String(n);
            el.style.display = '';
        })
        .catch(function() {});
})();
</script>
