@extends('tournament.layouts.app', ['title' => 'Edit Player', 'role' => 'team'])

@section('content')
<div class="container">
    <div class="page-header">
        <h1>
            <i class="fas fa-user-edit"></i>
            Update Player Details
        </h1>
        <div class="subtitle">
            <i class="fas fa-info-circle"></i>
            Edit player information and update your team roster.
        </div>
    </div>

    <div class="form-card">
        <div class="form-header">
            <h2>
                <i class="fas fa-clipboard-list"></i>
                Player Information
            </h2>
            <div class="player-id-badge">
                <i class="fas fa-id-card"></i> ID: {{ $player->player_id }}
            </div>
        </div>

        <form method="post" action="{{ route('team.players.update', ['id' => $player->player_id]) }}" class="form-body" id="editForm">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="player_name"><i class="fas fa-user"></i> Player Name <span class="required">*</span></label>
                <input type="text" id="player_name" name="player_name" value="{{ old('player_name', $player->player_name) }}" placeholder="Enter full name" required>
            </div>
            <div class="form-group">
                <label for="player_age"><i class="fas fa-calendar-alt"></i> Player Age <span class="required">*</span></label>
                <input type="number" id="player_age" name="player_age" value="{{ old('player_age', $player->player_age) }}" placeholder="Enter age (18-60)" min="18" max="60" required>
            </div>
            <div class="form-group">
                <label for="player_ic"><i class="fas fa-id-card"></i> IC Number <span class="required">*</span> <span class="hint">(exactly 12 digits)</span></label>
                <input type="text" id="player_ic" name="player_ic" value="{{ old('player_ic', $player->player_ic) }}" placeholder="e.g., 980101105678" maxlength="12" pattern="[0-9]{12}" inputmode="numeric" required>
                <div class="error-message" id="icError"><i class="fas fa-exclamation-circle"></i> IC number must be exactly 12 digits.</div>
            </div>
            <div class="form-group">
                <label for="player_phone"><i class="fas fa-phone"></i> Phone Number <span class="required">*</span> <span class="hint">(10-11 digits)</span></label>
                <input type="text" id="player_phone" name="player_phone" value="{{ old('player_phone', $player->player_phone) }}" placeholder="e.g., 0123456789" maxlength="11" pattern="[0-9]{10,11}" inputmode="numeric" required>
                <div class="error-message" id="phoneError"><i class="fas fa-exclamation-circle"></i> Phone number must be 10-11 digits.</div>
            </div>
            <div class="form-actions">
                <a href="{{ route('team.players.index') }}" class="btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
                <button type="submit" class="btn-primary" id="submitBtn">
                    <i class="fas fa-save"></i> Update Player
                </button>
            </div>
        </form>
    </div>

    <div class="info-footer">
        <i class="fas fa-shield-alt"></i>
        Player records are synchronized with the database
        <i class="fas fa-database"></i>
    </div>
</div>
@endsection