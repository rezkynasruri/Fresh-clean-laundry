
<header class="admin-navbar">
    <h5>@yield('page-heading', 'Dashboard Admin')</h5>

    <div class="admin-user">
        <span>{{ Auth::user()->username }}</span>
        <span class="badge bg-primary">Administrator</span>
    </div>
</header>

