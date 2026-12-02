@php
    $menus = [
        [
            'title' => 'Dashboard',
            'icon'  => 'Icon/dashboardIcon.png',
            'url'   => route('dashboard'),
            'route' => 'dashboard',
        ],
        [
            'title' => 'Daily Note',
            'icon'  => 'Icon/addnoteIcon.png',
            'url'   => route('daily-note'),
            'route' => 'daily-note',
        ]
    ];
@endphp

<aside class="group flex w-16 flex-col bg-white p-3 shadow-lg transition-all duration-300 hover:w-56">
    <nav class="flex flex-col gap-2 mt-3">
        @foreach ($menus as $menu)
            @php
                $isActive = request()->routeIs($menu['route']);
            @endphp
            <a href="{{ $menu['url'] }}"
               class="flex items-center gap-3 rounded-lg p-2 transition-colors {{ $isActive ? 'bg-blue-50 text-blue-600 font-semibold border-b-2 border-blue-600' : 'text-slate-700 hover:bg-slate-100' }}">
                <img src="{{ asset($menu['icon']) }}" alt="{{ $menu['title'] }}" class="w-8 shrink-0">
                <span class="whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 group-hover:pointer-events-auto transition-opacity duration-200">
                    {{ $menu['title'] }}
                </span>
            </a>
        @endforeach
    </nav>

    <div class="relative mt-auto">
        <div id="logout-menu" class="hidden absolute bottom-full left-0 mb-2 w-full min-w-max bg-white shadow-lg border border-slate-100 rounded-lg p-1 z-50">
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 p-2 rounded-md hover:bg-red-50 text-red-600 text-sm font-medium transition-colors">
                    <img src="{{ asset('Icon/logoutIcon.png') }}" alt="Log Out" class="w-8 shrink-0">
                    <span>Log Out</span>
                </button>
            </form>
        </div>

        <button type="button" id="account-btn" class="w-full flex items-center gap-3 rounded-lg p-2 hover:bg-slate-100 transition-colors text-left">
            <img src="{{ asset('Icon/accountIcon.png') }}" alt="Account" class="w-8 shrink-0">
            <span class="whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 group-hover:pointer-events-auto transition-opacity duration-200">
                Account
            </span>
        </button>
    </div>
</aside>

<script>
    const accountBtn = document.getElementById('account-btn');
    const logoutMenu = document.getElementById('logout-menu');

    accountBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        logoutMenu.classList.toggle('hidden');
    });

    document.addEventListener('click', (e) => {
        if (!logoutMenu.contains(e.target) && !accountBtn.contains(e.target)) {
            logoutMenu.classList.add('hidden');
        }
    });
</script>
