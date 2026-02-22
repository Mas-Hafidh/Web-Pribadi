@extends('layouts.admin')

@section('title', 'Login Admin - Antzhvfn')

@section('content')
<div class="login-container">
    <div class="login-box">
        <h1>Admin Login</h1>
        <p class="login-subtitle">Antzhvfn</p>
        
        <form action="{{ route('admin.login.post') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required autofocus>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">Login</button>
        </form>
        
        <div class="login-info">
            <p class="small-text">Default credentials: admin / antzhvfn2024</p>
        </div>
    </div>
</div>
@endsection
