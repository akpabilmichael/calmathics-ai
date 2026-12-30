<nav class="admin-subnav" aria-label="Peer Learning administration">
    <a href="{{ route('admin.peer.dashboard') }}" class="{{ request()->routeIs('admin.peer.dashboard') ? 'is-active' : '' }}">Dashboard</a>
    <a href="{{ route('admin.peer.students.index') }}" class="{{ request()->routeIs('admin.peer.students*') ? 'is-active' : '' }}">Students</a>
    <a href="{{ route('admin.peer.applications.index') }}" class="{{ request()->routeIs('admin.peer.applications*') ? 'is-active' : '' }}">Mentor applications</a>
    <a href="{{ route('admin.peer.mentors.index') }}" class="{{ request()->routeIs('admin.peer.mentors*') ? 'is-active' : '' }}">Mentors</a>
    <a href="{{ route('admin.peer.sessions.index') }}" class="{{ request()->routeIs('admin.peer.sessions*') ? 'is-active' : '' }}">Sessions</a>
    <a href="{{ route('admin.peer.reports.index') }}" class="{{ request()->routeIs('admin.peer.reports*') ? 'is-active' : '' }}">Reports</a>
    <a href="{{ route('admin.peer.questions.index') }}" class="{{ request()->routeIs('admin.peer.questions*') ? 'is-active' : '' }}">Discussions</a>
    <a href="{{ route('admin.peer.resources.index') }}" class="{{ request()->routeIs('admin.peer.resources*') ? 'is-active' : '' }}">Resources</a>
    <a href="{{ route('admin.peer.schools.index') }}" class="{{ request()->routeIs('admin.peer.schools*') ? 'is-active' : '' }}">Schools</a>
    <a href="{{ route('admin.peer.school-requests.index') }}" class="{{ request()->routeIs('admin.peer.school-requests*') ? 'is-active' : '' }}">School requests</a>
    <a href="{{ route('admin.peer.verifications.index') }}" class="{{ request()->routeIs('admin.peer.verifications*') ? 'is-active' : '' }}">Verifications</a>
    <a href="{{ route('admin.peer.catalog.index') }}" class="{{ request()->routeIs('admin.peer.catalog*') ? 'is-active' : '' }}">Catalog</a>
    <a href="{{ route('admin.peer.rewards.index') }}" class="{{ request()->routeIs('admin.peer.rewards*') ? 'is-active' : '' }}">Rewards</a>
    <a href="{{ route('admin.peer.audit.index') }}" class="{{ request()->routeIs('admin.peer.audit*') ? 'is-active' : '' }}">Audit log</a>
    <a href="{{ route('admin.peer.settings.index') }}" class="{{ request()->routeIs('admin.peer.settings*') ? 'is-active' : '' }}">Settings</a>
</nav>
