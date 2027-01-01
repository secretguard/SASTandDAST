<nav class="card side" aria-label="Account pages" style="padding:12px">
    @foreach(['/dashboard' => 'Overview', '/orders' => 'My Orders', '/profile' => 'Profile', '/change-password' => 'Change password', '/logout' => 'Log out'] as $url => $label)
    <a href="{{ $url }}" @if('/' . request()->path() === $url) class="on" aria-current="page" @endif>{{ $label }}</a>
    @endforeach
</nav>
