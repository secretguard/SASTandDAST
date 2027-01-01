@extends('layouts.app')
@section('title','Sign in')
@section('content')
<div class="auth"><div class="card">
    <h1>Sign in</h1>
    <p class="muted">Track your orders and check out faster.</p>
    <form method="POST" action="/login">
        @csrf
        <div class="field"><label for="email">Email</label><input type="email" id="email" name="email" autocomplete="email" required></div>
        <div class="field"><label for="password">Password</label><input type="password" id="password" name="password" autocomplete="current-password" required></div>
        <button type="submit" class="btn full">Sign in</button>
    </form>
    <p style="margin-top:20px;text-align:center">New here? <a href="/register">Create an account</a></p>
</div></div>
@endsection
