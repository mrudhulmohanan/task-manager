<!-- Sidebar -->
<style>
    .sidebar {
        background: #1e2a5a;
        min-height: 100vh;
    }

    .sidebar .brand {
        border-bottom: 1px solid rgba(255, 255, 255, .15);
    }

    .sidebar .nav-link {
        color: #c7cdea;
        margin: .15rem .75rem;
        padding: .65rem .9rem;
        border-radius: .5rem;
        font-weight: 500;
    }

    .sidebar .nav-link:hover,
    .sidebar .nav-link:focus-visible {
        background: rgba(255, 255, 255, .1);
        color: #fff;
    }

    .sidebar .nav-link.active {
        background: #fff;
        color: #1e2a5a;
        font-weight: 700;
    }

    @media (max-width: 767.98px) {
        .sidebar {
            min-height: auto;
        }
    }
</style>

<div class="col-md-2 p-0 sidebar">

    <div class="brand p-3">
        <h4 class="mb-0 fw-bold text-white">Task Manager</h4>
    </div>

    @php
        $links = [
            ['label' => 'Dashboard', 'route' => 'dashboard', 'active' => 'dashboard'],
            ['label' => 'My Tasks', 'route' => 'tasks.my-tasks', 'active' => 'tasks.my-tasks'],
            ['label' => 'Projects', 'route' => 'projects.index', 'active' => 'projects.*'],
            ['label' => 'Tags', 'route' => 'tags.index', 'active' => 'tags.*'],
        ];

        if (Auth::id() === 1) {
            $links[] = ['label' => 'Users', 'route' => 'users.index', 'active' => 'users.*'];
        }
    @endphp

    <ul class="nav flex-column py-3">
        @foreach ($links as $link)
            <li class="nav-item">
                <a href="{{ route($link['route']) }}"
                    class="nav-link {{ request()->routeIs($link['active']) ? 'active' : '' }}"
                    @if (request()->routeIs($link['active'])) aria-current="page" @endif>
                    {{ $link['label'] }}
                </a>
            </li>
        @endforeach
    </ul>

</div>
