@extends('layouts.app')
@section('title','Change password')
@section('content')
<div class="account">
    @include('partials.account')
    <div class="card" style="max-width:520px">
        <h1 style="margin-bottom:20px">Change password</h1>
        <form method="POST" action="/change-password">
            <div class="field"><label for="new_password">New password</label><input type="password" id="new_password" name="new_password" autocomplete="new-password" required></div>
            <div class="field"><label for="confirm_password">Confirm new password</label><input type="password" id="confirm_password" name="confirm_password" autocomplete="new-password" required></div>
            <button type="submit" class="btn">Save new password</button>
        </form>
    </div>
</div>
@endsection
