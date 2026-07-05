@extends('tournament.layouts.app', ['title' => 'Update Team', 'role' => 'team'])

@section('content')
<div class="container">
    <div class="page-header">
        <h1>
            <i class="fas fa-edit"></i>
            Update Team Details
        </h1>
        <div class="subtitle">
            <i class="fas fa-info-circle"></i>
            Update your manager, contact number and address.
        </div>
    </div>

    <div class="form-card">
        <div class="form-header">
            <h2>
                <i class="fas fa-clipboard-list"></i>
                Team Information
            </h2>
            <div class="team-name-badge">
                <i class="fas fa-shield-alt"></i> {{ $team->team_name }}
            </div>
        </div>

        <form method="post" action="{{ route('team.profile.update') }}" class="form-body">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="team_name"><i class="fas fa-users"></i> Team Name</label>
                <input type="text" id="team_name" value="{{ $team->team_name }}" disabled>
                <div class="helper-note compact"><i class="fas fa-lock"></i> Team name cannot be changed</div>
            </div>
            <div class="form-group">
                <label for="manager_name"><i class="fas fa-user-tie"></i> Manager Name <span class="required">*</span></label>
                <input type="text" id="manager_name" name="manager_name" value="{{ old('manager_name', $team->manager_name) }}" placeholder="Enter manager's full name" required>
            </div>
            <div class="form-group">
                <label for="manager_phone"><i class="fas fa-phone"></i> Manager Phone <span class="required">*</span></label>
                <input type="text" id="manager_phone" name="manager_phone" value="{{ old('manager_phone', $team->manager_phone) }}" placeholder="e.g., 012-3456789" required>
            </div>
            <div class="form-group">
                <label for="address"><i class="fas fa-map-pin"></i> Address <span class="required">*</span></label>
                <input type="text" id="address" name="address" value="{{ old('address', $team->address) }}" placeholder="Enter team address" required>
            </div>
            <div class="form-actions">
                <a href="{{ route('team.players.index') }}" class="btn-secondary">
                    <i class="fas fa-arrow-left"></i> Cancel
                </a>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save"></i> Update Team
                </button>
            </div>
        </form>
    </div>

    <div class="info-footer">
        <i class="fas fa-shield-alt"></i>
        Team records are synchronized with the database
        <i class="fas fa-database"></i>
    </div>
</div>
@endsection