<style>
    .top-nav {
        background: #fff;
        border-bottom: 1px solid #e5e7eb;
        min-height: 4rem;
    }

    .top-nav .navbar-brand {
        color: #1e2a5a;
        font-weight: 700;
    }

    .nav-avatar {
        width: 2.25rem;
        height: 2.25rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #e0e7ff;
        color: #3730a3;
        border-radius: 50%;
        font-weight: 700;
    }
</style>

<nav class="navbar top-nav px-4">
    <span class="navbar-brand mb-0 h5">
        @yield('title', 'Dashboard')
    </span>

    @auth
        <div class="ms-auto d-flex align-items-center gap-3">
            <div class="d-flex align-items-center gap-2">
                <span class="nav-avatar" aria-hidden="true">
                    {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(Auth::user()->name, 0, 1)) }}
                </span>
                <span class="fw-semibold d-none d-sm-inline">{{ Auth::user()->name }}</span>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    {{ __('Log Out') }}
                </button>
            </form>
        </div>
    @endauth
</nav>
