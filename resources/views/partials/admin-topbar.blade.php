<header class="admin-topbar">
    <h1 class="admin-topbar-title">
        @if (request()->routeIs('places.edit', 'places.update', 'places.image.*', 'places.delete'))
            Edit place
        @elseif (request()->routeIs('places*'))
            Place manager
        @elseif (request()->routeIs('admin.dashboard'))
            Dashboard
        @elseif (request()->routeIs('admin.categories*'))
            Categories
        @elseif (request()->routeIs('admin.featured-places*'))
            Featured destinations
        @elseif (request()->routeIs('admin.featured-profiles*'))
            People & businesses
        @elseif (request()->routeIs('admin.profile*'))
            Profile & settings
        @elseif (request()->routeIs('newsletter.subscribers'))
            Newsletter signups
        @else
            Admin workspace
        @endif
    </h1>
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
