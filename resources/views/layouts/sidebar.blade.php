        <!-- Sidebar -->
        <div class="col-md-2 p-0 sidebar">

            <div class="p-3 border-bottom">
                <h4 class="mb-0 text-primary">
                    Task Manager
                </h4>
            </div>

            <ul class="nav flex-column mt-3">

                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link">
                            Dashboard
                        </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('tasks.my-tasks') }}" class="nav-link">
                            My Tasks
                        </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('projects.index') }}" class="nav-link">
                            Projects
                        </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('tags.index') }}" class="nav-link">
                            Tags
                        </a>
                </li>
            </ul>

        </div>
