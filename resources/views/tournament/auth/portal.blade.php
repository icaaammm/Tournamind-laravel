@extends('tournament.layouts.app', ['title' => 'Tournament Manager | Login Portal', 'bodyClass' => 'portal-page'])

@section('content')
<div class="login-container">
    <div class="brand-header">
        <div class="logo-icon">
            <i class="fas fa-trophy"></i>
        </div>
        <h1>Tournament Manager</h1>
        <p>Sign in to access your team dashboard</p>
    </div>

    <div class="glass-card">
        <div class="form">
            <form class="register-form" method="post" action="{{ route('team.register') }}" style="{{ $mode === 'register' ? '' : 'display:none;' }}">
                @csrf
                <div class="form-title">
                    <h2><i class="fas fa-user-plus"></i> Team Registration</h2>
                    <div class="subtitle">Create your team account</div>
                </div>

                <input type="text" placeholder="Team Name" name="team_name" value="{{ old('team_name') }}" required>
                <input type="text" placeholder="Manager Name" name="manager_name" value="{{ old('manager_name') }}" required>
                <input type="text" placeholder="Manager Phone" name="manager_phone" value="{{ old('manager_phone') }}" required>
                <input type="text" placeholder="Address" name="address" value="{{ old('address') }}" required>
                <input type="password" placeholder="Password" name="password" required>

                <button type="submit" class="btn"><i class="fas fa-check-circle"></i> Register Team</button>

                <div class="form-footer">
                    Already registered? <a href="#" class="link" data-show="login">Sign In</a>
                </div>
            </form>

            <form class="login-form" method="post" action="{{ route('team.login') }}" style="{{ in_array($mode, ['register', 'admin'], true) ? 'display:none;' : '' }}">
                @csrf
                <div class="form-title">
                    <h2><i class="fas fa-sign-in-alt"></i> Team Portal</h2>
                    <div class="subtitle">Sign in to your team account</div>
                </div>

                <input type="text" placeholder="Team Name" name="teamname" value="{{ old('teamname') }}" required>
                <input type="password" placeholder="Password" name="password" required>

                <button type="submit" name="btnsubmit" class="btn"><i class="fas fa-arrow-right"></i> Login</button>

                <div class="admin-link-section">
                    <a href="#" class="link" data-show="admin"><i class="fas fa-shield-alt"></i> Admin Portal</a>
                </div>

                <div class="form-footer">
                    Not registered? <a href="#" class="link" data-show="register">Register Now</a>
                </div>
            </form>

            <form class="admin-form" method="post" action="{{ route('admin.login') }}" style="{{ $mode === 'admin' ? '' : 'display:none;' }}">
                @csrf
                <div class="form-title">
                    <h2><i class="fas fa-user-shield"></i> Admin Portal</h2>
                    <div class="subtitle">Administrator access only</div>
                </div>

                <input type="text" name="adminsid" maxlength="12" required placeholder="Admin ID">
                <input type="password" name="adminpass" maxlength="10" required placeholder="Password">

                <button type="submit" name="btnsubmit" value="LOGIN" class="btn"><i class="fas fa-lock"></i> Admin Login</button>

                <div class="admin-link-section">
                    <a href="#" class="link" data-show="login"><i class="fas fa-arrow-left"></i> Team Portal</a>
                </div>
            </form>
        </div>
    </div>

    <div style="text-align: center; margin-top: 1.5rem; font-size: 0.75rem; color: #6c86a0;">
        <i class="fas fa-shield-alt"></i> Secure tournament management system
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/tournament-portal.js') }}"></script>
@endpush