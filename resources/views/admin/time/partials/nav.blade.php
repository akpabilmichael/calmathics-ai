<nav class="admin-subnav" aria-label="TiME administration">
    <a href="{{ route('admin.time.dashboard') }}" class="{{ request()->routeIs('admin.time.dashboard') ? 'is-active' : '' }}">Dashboard</a>
    <a href="{{ route('admin.time.schools.index') }}" class="{{ request()->routeIs('admin.time.schools*') ? 'is-active' : '' }}">Schools</a>
    <a href="{{ route('admin.time.trainings.index') }}" class="{{ request()->routeIs('admin.time.trainings*') ? 'is-active' : '' }}">Training sessions</a>
    <a href="{{ route('admin.time.teachers.index') }}" class="{{ request()->routeIs('admin.time.teachers*') ? 'is-active' : '' }}">Teacher assessments</a>
    <a href="{{ route('admin.time.students.index') }}" class="{{ request()->routeIs('admin.time.students*') ? 'is-active' : '' }}">Student assessments</a>
    <a href="{{ route('admin.time.students.batches') }}" class="{{ request()->routeIs('admin.time.students.batches*') ? 'is-active' : '' }}">Sample batches</a>
    <a href="{{ route('admin.time.reports.index') }}" class="{{ request()->routeIs('admin.time.reports*') ? 'is-active' : '' }}">Reports</a>
    @if(auth()->user()->role === 'admin')
        <a href="{{ route('admin.time.partners.index') }}" class="{{ request()->routeIs('admin.time.partners*') ? 'is-active' : '' }}">Partner logos</a>
        <a href="{{ route('admin.time.coordinators.index') }}" class="{{ request()->routeIs('admin.time.coordinators*') ? 'is-active' : '' }}">Coordinators</a>
    @endif
</nav>
