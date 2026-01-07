<aside class="admin-sidebar">

    <div class="flex items-center gap-2 mb-2">
        <img src="{{ asset('images/favicon.png') }}" class="w-9" alt="AFSAN">
        <h4 class="text-emerald-400 font-bold mb-0">ADMIN AFSAN</h4>
    </div>

    <p class="text-sm text-emerald-200 mb-6">Smart Admin</p>

    {{-- DASHBOARD --}}
    <a href="{{ route('admin.dashboard') }}"
       class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>
    </a>

    {{-- USERS --}}
    <a href="{{ route('admin.users.index') }}"
       class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
        <i class="bi bi-people"></i>
        <span>Kelola User</span>
    </a>

    {{-- PRODUCTS --}}
    <a href="{{ route('admin.products.index') }}"
       class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
        <i class="bi bi-box"></i>
        <span>Produk</span>
    </a>

    {{-- ORDERS --}}
    <a href="{{ route('admin.orders.index') }}"
       class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
        <i class="bi bi-cart"></i>
        <span>Order</span>
    </a>

    {{-- MEAL PLANS --}}
    <a href="{{ route('admin.meal-plans.index') }}"
       class="{{ request()->routeIs('admin.meal-plans.*') ? 'active' : '' }}">
        <i class="bi bi-calendar2-week"></i>
        <span>Meal Plans</span>
    </a>

    {{-- WORKOUTS --}}
    <a href="{{ route('admin.workouts.index') }}"
       class="{{ request()->routeIs('admin.workouts.*') ? 'active' : '' }}">
        <i class="bi bi-activity"></i>
        <span>Workouts</span>
    </a>

    {{-- ARTICLES --}}
    <a href="{{ route('admin.articles.index') }}"
       class="{{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
        <i class="bi bi-newspaper"></i>
        <span>Artikel</span>
    </a>

    {{-- BADGES (OPSIONAL: aktifkan kalau route + CRUD badges sudah ada) --}}
    @if (Route::has('admin.badges.index'))
        <a href="{{ route('admin.badges.index') }}"
           class="{{ request()->routeIs('admin.badges.*') ? 'active' : '' }}">
            <i class="bi bi-award"></i>
            <span>Badges</span>
        </a>
    @endif
</aside>
