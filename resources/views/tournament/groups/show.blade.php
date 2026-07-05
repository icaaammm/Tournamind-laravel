@extends('tournament.layouts.app', ['title' => 'Team Groups', 'role' => $role])

@section('content')
<div class="container">
    <div class="page-header">
        <h1>
            <i class="fas fa-layer-group"></i>
            Team Groups
        </h1>
        <div class="sub-header">
            <i class="fas fa-info-circle"></i>
            Tournament group stage allocation for Groups A through D.
        </div>
    </div>

    @if ($validation)
        @if (! $validation['valid'])
            <div class="validation-message error">
                <i class="fas fa-exclamation-triangle"></i>
                <div>
                    <strong>Cannot Generate Groups</strong>
                    <p>{!! $validation['message'] !!}</p>
                    <div class="helper-note compact">
                        <i class="fas fa-info-circle"></i> Each team must have at least <strong>6 registered players</strong> before groups can be generated.
                    </div>
                    <a href="{{ route('admin.teams') }}" class="btn-view-teams">
                        <i class="fas fa-arrow-right"></i> View Teams
                    </a>
                </div>
            </div>
        @elseif ($groupsExist)
            <div class="validation-message warning">
                <i class="fas fa-info-circle"></i>
                <div>
                    <strong>Groups Already Exist</strong>
                    <p>Reset existing groups before regenerating the draw.</p>
                </div>
            </div>
        @else
            <div class="validation-message success">
                <i class="fas fa-check-circle"></i>
                <div>
                    <strong>Ready to Generate Groups</strong>
                    <p>{{ $validation['message'] }}</p>
                </div>
            </div>
        @endif
    @endif

    <div class="groups-grid">
        @foreach (['A', 'B', 'C', 'D'] as $group)
            <div class="group-card" data-group="{{ $group }}">
                <div class="group-header">
                    <div class="group-title">
                        <span class="group-letter">Group {{ $group }}</span>
                        <span class="group-badge">
                            <i class="fas fa-futbol"></i> Group Stage
                        </span>
                    </div>
                    <div class="team-count">
                        <i class="fas fa-users"></i> {{ $groups[$group]->count() }} Team(s)
                    </div>
                </div>
                <div class="team-list">
                    @forelse ($groups[$group] as $row)
                        <div class="team-item">
                            <div class="team-position">{{ $loop->iteration }}</div>
                            <div class="team-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <div class="team-name">{{ $row->team_name }}</div>
                            <div class="team-status">
                                <i class="fas fa-flag-checkered"></i> Competing
                            </div>
                        </div>
                    @empty
                        <div class="empty-group">
                            <i class="fas fa-users-slash"></i>
                            <span>No teams assigned to Group {{ $group }} yet.</span>
                        </div>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>

    @if (! $groupsExist)
        <div class="alert-message info">
            <i class="fas fa-info-circle"></i>
            <span>No groups have been generated yet.</span>
        </div>
    @endif

    @if ($role === 'admin')
        <div class="action-section">
            @if ($validation && $validation['valid'] && ! $groupsExist)
                <form method="post" action="{{ route('admin.groups.generate') }}" style="display: inline;">
                    @csrf
                    <button type="submit" name="generate" class="btn-primary">
                        <i class="fas fa-random"></i> Generate Groups & Shuffle
                    </button>
                </form>
            @else
                <button type="button" class="btn-primary" disabled>
                    <i class="fas fa-lock"></i> Generate Groups (Locked)
                </button>
            @endif

            @if ($groupsExist)
                <form method="post" action="{{ route('admin.groups.clear') }}" style="display: inline;" onsubmit="return confirm('Are you sure you want to clear all existing groups? This action cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" name="clear_groups" class="btn-secondary">
                        <i class="fas fa-undo"></i> Reset Groups
                    </button>
                </form>
            @endif
        </div>

        <!-- <div class="form-card seeded-card">
            <div class="form-header">
                <h2>
                    <i class="fas fa-crown"></i>
                    Seeded Group Draw
                </h2>
                <div class="team-count"><i class="fas fa-star"></i> Optional</div>
            </div>
            <form class="form-body" method="post" action="{{ route('admin.groups.seeded') }}">
                @csrf
                <div class="form-row">
                    @foreach (['champion' => 'Champion - A1', 'second' => 'Second - B1', 'third' => 'Third - C1', 'fourth' => 'Fourth - D1'] as $field => $label)
                        <div class="form-group">
                            <label for="{{ $field }}"><i class="fas fa-shield-alt"></i> {{ $label }}</label>
                            <select id="{{ $field }}" name="{{ $field }}">
                                <option value="">None</option>
                                @foreach ($teams as $team)
                                    <option value="{{ $team->team_name }}">{{ $team->team_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endforeach
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-shuffle"></i> Generate Seeded Groups
                    </button>
                </div>
            </form>
        </div> -->
    @endif

    <div class="info-footer">
        <i class="fas fa-shield-alt"></i>
        Groups are determined by tournament draw and seeding criteria
        <i class="fas fa-chart-line"></i>
    </div>
</div>
@endsection