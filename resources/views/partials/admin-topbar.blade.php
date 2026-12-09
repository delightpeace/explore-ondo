<header class="admin-topbar">
    @if (request()->routeIs('places*'))
        <span class="admin-topbar-title">Place manager</span>
    @endif
    <details class="admin-profile-menu">
        <summary aria-label="Open profile menu">
            @if (auth()->user()->profile_photo_path)
                <img src="{{ asset('storage/'.auth()->user()->profile_photo_path) }}" alt="">
            @else
                <span>{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
            @endif
        </summary>
        <div class="admin-profile-dropdown">
            <div class="admin-profile-identity"><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->email }}</small></div>
            <a href="{{ route('admin.profile') }}">Edit profile</a>
            <a href="{{ route('admin.profile') }}#photo">Add profile picture</a>
            <a href="{{ route('admin.profile') }}#settings">Settings</a>
            <a href="{{ route('logout') }}">Log out</a>
        </div>
    </details>
</header>
