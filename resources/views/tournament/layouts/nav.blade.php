@php
    $adminLinks = [
        ['admin.dashboard', 'fas fa-tachometer-alt', 'Menu'],
        ['admin.teams', 'fas fa-users', 'Registered Teams'],
        ['admin.teams.delete', 'fas fa-trash-alt', 'Delete a Team'],
        ['admin.groups', 'fas fa-layer-group', 'Group'],
        ['admin.matches', 'fas fa-futbol', 'Matches'],
        ['admin.standings', 'fas fa-chart-line', 'Group Standing'],
        ['admin.playoffs', 'fas fa-chart-simple', 'Play-Off'],
        ['admin.results', 'fas fa-poll', 'Result'],
    ];

    $teamLinks = [
        ['team.dashboard', 'fas fa-home', 'Menu'],
        ['team.players.create', 'fas fa-user-plus', 'Player'],
        ['team.players.index', 'fas fa-users', 'List Player'],
        ['team.registered-teams', 'fas fa-trophy', 'Registered Teams'],
        ['team.groups', 'fas fa-layer-group', 'Group'],
        ['team.matches', 'fas fa-futbol', 'Matches'],
        ['team.standings', 'fas fa-chart-line', 'Group Standing'],
        ['team.playoffs', 'fas fa-chart-simple', 'Play-Off'],
    ];

    $links = $role === 'admin' ? $adminLinks : $teamLinks;
    $homeRoute = $role === 'admin' ? 'admin.dashboard' : 'team.dashboard';
@endphp

<nav class="navbar" data-tournament-nav>
    <div class="nav-mobile-bar">
        <a class="nav-brand" href="{{ route($homeRoute) }}">
            <i class="fas fa-trophy"></i>
            <span>{{ $role === 'admin' ? 'Admin' : 'Team' }}</span>
        </a>
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="tournament-nav-links" aria-label="Open navigation menu">
            <i class="fas fa-bars"></i>
        </button>
    </div>

    <div class="nav-links" id="tournament-nav-links">
        @foreach ($links as [$route, $icon, $label])
            <a href="{{ route($route) }}" class="{{ request()->routeIs($route) ? 'active' : '' }}">
                <i class="{{ $icon }}"></i> {{ $label }}
            </a>
        @endforeach
        <a href="{{ route('legacy.logout') }}" onclick="return confirm('Are you sure you want to logout?')">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</nav>

<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-tournament-nav]').forEach((nav) => {
        const toggle = nav.querySelector('.nav-toggle');
        const links = nav.querySelector('.nav-links');

        if (!toggle || !links) {
            return;
        }

        toggle.addEventListener('click', () => {
            const isOpen = links.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            toggle.querySelector('i').className = isOpen ? 'fas fa-times' : 'fas fa-bars';
        });

        links.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                links.classList.remove('is-open');
                toggle.setAttribute('aria-expanded', 'false');
                toggle.querySelector('i').className = 'fas fa-bars';
            });
        });
    });
});
</script>