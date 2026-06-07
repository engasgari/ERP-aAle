@php
    $navLinks = [
        ['label' => 'داشبورد', 'route' => 'dashboard', 'active' => 'dashboard'],
        ['label' => 'پروژه‌ها', 'route' => 'projects.index', 'active' => 'projects.*'],
        ['label' => 'پرسنل', 'route' => 'employees.index', 'active' => 'employees.*'],
        ['label' => 'کارکرد', 'route' => 'work-logs.index', 'active' => 'work-logs.*'],
        ['label' => 'حقوق', 'route' => 'salaries.index', 'active' => 'salaries.*'],
        ['label' => 'انبار', 'route' => 'warehouse-transactions.index', 'active' => ['warehouse-transactions.*', 'warehouses.*']],
        ['label' => 'مالی', 'route' => 'financial-transactions.index', 'active' => 'financial-transactions.*'],
        ['label' => 'گزارش‌ها', 'route' => 'management-reports.index', 'active' => 'management-reports.*'],
        ['label' => 'دسترسی‌ها', 'route' => 'access.users.index', 'active' => 'access.*'],
    ];
@endphp

<nav class="erp-top-nav">
    <div class="erp-nav-inner">
        <a href="{{ route('dashboard') }}" wire:navigate class="erp-brand">
            <span class="erp-brand-mark">ERP</span>
            <span>مدیریت ERP</span>
        </a>

        <div class="erp-nav-menu">
            @foreach ($navLinks as $link)
                @php
                    $patterns = (array) $link['active'];
                    $isActive = collect($patterns)->contains(fn ($pattern) => request()->routeIs($pattern));
                @endphp
                <a href="{{ route($link['route']) }}" wire:navigate class="erp-nav-link {{ $isActive ? 'is-active' : '' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach
        </div>

        <div class="erp-nav-user">
            @auth
                <a href="{{ route('profile.edit') }}" wire:navigate class="erp-user-link">{{ Auth::user()->name }}</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="erp-logout">خروج</button>
                </form>
            @endauth
        </div>
    </div>
</nav>
