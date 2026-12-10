<nav class="navbar px-4">
    <span class="navbar-brand mb-0 h5">
        @yield('title', 'Dashboard')
    </span>
    @auth
        <div class="ms-auto d-flex align-items-center gap-3">
            <span class="fw-semibold">{{ Auth::user()->name }}</span>

            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    {{ __('Log Out') }}
                </button>
            </form>
        </div>
    @endauth
</nav>
