@extends('layouts.app')
@section('title','Profile')
@section('content')
<div class="account">
    @include('partials.account')
    <div class="card">
        <h1 style="margin-bottom:20px">Profile</h1>
        <div class="who">
            @if($user->avatar)
                <img class="face" src="{{ $user->avatar }}" alt="Your profile picture">
            @else
                <span class="face" aria-hidden="true">{{ Str::upper(Str::substr($user->name, 0, 1)) }}</span>
            @endif
            <div><h2>{{ $user->name }}</h2><span class="muted">Customer since {{ $user->created_at->format('M Y') }}</span></div>
        </div>
        <dl class="info">
            <dt>Email</dt><dd>{{ $user->email }}</dd>
            <dt>Role</dt><dd>{{ $user->role }}</dd>
            <dt>Joined</dt><dd>{{ $user->created_at->format('d M Y') }}</dd>
        </dl>
        <h3 style="margin:28px 0 10px">Profile picture</h3>
        <form method="POST" action="/profile/upload-avatar" enctype="multipart/form-data">
            @csrf
            <div class="field"><input type="file" name="avatar" aria-label="Choose a picture" required></div>
            <button type="submit" class="btn">Upload</button>
        </form>
    </div>
</div>
@endsection
