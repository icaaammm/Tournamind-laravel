@extends('tournament.layouts.app', ['title' => 'Add Player', 'role' => 'team'])

@section('content')
<div class="container">
    <div class="page-header">
        <h1>
            <i class="fas fa-clipboard-list"></i>
            Player Registration
        </h1>
        <div class="team-badge">
            <i class="fas fa-shield-alt"></i>
            {{ $team->team_name }}
            <i class="fas fa-check-circle"></i>
            Active Team
        </div>
        <div class="helper-note">
            <i class="fas fa-info-circle"></i>
            Add one or more players for your team roster.
        </div>
    </div>

    <div class="form-card">
        <div class="form-header">
            <h2>
                <i class="fas fa-users"></i>
                Add Player Information
            </h2>
            <button type="button" id="addRow" class="add-row-btn">
                <i class="fas fa-plus-circle"></i> Add Another Player
            </button>
        </div>

        <form action="{{ route('team.players.store') }}" method="post" id="playerForm">
            @csrf
            <div class="table-wrapper">
                <table class="players-table" id="playerTable">
                    <thead>
                        <tr>
                            <th style="width: 6%;">#</th>
                            <th style="width: 28%;">Full Name <span class="required-star">*</span></th>
                            <th style="width: 12%;">Age <span class="required-star">*</span></th>
                            <th style="width: 25%;">IC Number <span class="required-star">*</span></th>
                            <th style="width: 25%;">Phone Number <span class="required-star">*</span></th>
                            <th style="width: 4%;">Action</th>
                        </tr>
                    </thead>
                    <tbody id="playerRows">
                        <tr>
                            <td class="row-number">1</td>
                            <td><input type="text" name="player_name[]" placeholder="e.g., Ahmad Faiz Bin Abdullah" required></td>
                            <td><input type="number" name="player_age[]" min="18" max="60" placeholder="18-60" required></td>
                            <td><input type="text" name="player_ic[]" placeholder="e.g., 980101105678" maxlength="20" required></td>
                            <td><input type="text" name="player_phone[]" placeholder="e.g., 0123456789" maxlength="20" required></td>
                            <td>
                                <button type="button" class="delete-btn" title="Remove Player">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="team-info-section">
                <div class="team-info-label">
                    <i class="fas fa-tag"></i>
                    Team Assignment
                </div>
                <div class="team-readonly-field">
                    <i class="fas fa-users"></i>
                    {{ $team->team_name }}
                    <i class="fas fa-lock lock-icon"></i>
                </div>
                <input type="hidden" id="team_name" name="player_team" value="{{ $team->team_name }}">
                <div class="helper-note compact">
                    <i class="fas fa-info-circle"></i> Team is automatically assigned
                </div>
            </div>

            <div class="form-actions">
                <a class="btn-secondary" href="{{ route('team.players.index') }}">
                    <i class="fas fa-arrow-left"></i> Cancel
                </a>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-check-circle"></i> Register Players
                </button>
            </div>
        </form>
    </div>

    <div class="info-footer">
        <i class="fas fa-shield-alt"></i>
        Player data will be saved securely
        <i class="fas fa-database"></i>
    </div>
</div>
@endsection

@push('scripts')
<script>
const playerRows = document.getElementById('playerRows');
const addRow = document.getElementById('addRow');

function refreshRows() {
    playerRows.querySelectorAll('tr').forEach((row, index) => {
        row.querySelector('.row-number').textContent = index + 1;
    });
}

addRow.addEventListener('click', () => {
    const first = playerRows.querySelector('tr');
    const clone = first.cloneNode(true);
    clone.querySelectorAll('input').forEach((input) => input.value = '');
    playerRows.appendChild(clone);
    refreshRows();
});

playerRows.addEventListener('click', (event) => {
    const button = event.target.closest('.delete-btn');
    if (!button) return;
    if (playerRows.querySelectorAll('tr').length === 1) return;
    button.closest('tr').remove();
    refreshRows();
});
</script>
@endpush