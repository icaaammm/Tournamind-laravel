@extends('tournament.layouts.app', ['title' => 'Admin Sign-Up', 'bodyClass' => 'simple-auth-page'])

@section('content')
<div class="form-container">
    <div class="glass-panel">
        <h2>Admin Sign-Up</h2>
        <form method="post" action="{{ route('admin.signup.store') }}">
            @csrf
            <input type="text" name="AdminId" required placeholder="Admin ID">
            <input type="password" name="password" required placeholder="Password">
            <button class="btn" type="submit" name="btnsubmit">Sign Up</button>
        </form>
        <a href="{{ route('portal', ['mode' => 'admin']) }}" class="link mt-2">&larr; Back to Login</a>
    </div>
</div>
@endsection