@extends('layouts.app')
@section('title','Create an account')
@section('content')
<div class="auth"><div class="card">
    <h1>Create an account</h1>
    <p class="muted">Save your details and see your orders in one place.</p>
    <form method="POST" action="/register">
        @csrf
        <div class="field"><label for="name">Full name</label><input type="text" id="name" name="name" autocomplete="name" required></div>
        <div class="field"><label for="email">Email</label><input type="email" id="email" name="email" autocomplete="email" required></div>
        <div class="field"><label for="password">Password</label><input type="password" id="password" name="password" autocomplete="new-password" required></div>
        <button type="submit" class="btn full">Create account</button>
    </form>
    <p style="margin-top:20px;text-align:center">Already have an account? <a href="/login">Sign in</a></p>
</div></div>
@endsection
