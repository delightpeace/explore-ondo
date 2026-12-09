<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>Dashboard | Explore Ondo Admin</title>
    <link rel="stylesheet" href="{{ asset('css-admin-sidebar.css') }}?v={{ md5_file(public_path('css-admin-sidebar.css')) }}">
    <style>
        .dashboard-header { display:flex; justify-content:space-between; align-items:flex-end; gap:20px; margin-bottom:28px; }
        .eyebrow { margin:0 0 8px; color:#7d8b48; font-size:10px; font-weight:700; letter-spacing:1.8px; text-transform:uppercase; }
        .dashboard-header h1 { margin:0 0 7px; font:600 36px 'Playfair Display',Georgia,serif; }
        .dashboard-header p:last-child { margin:0; color:#68736b; font-size:13px; }
        .dashboard-date { color:#68736b; font-size:11px; white-space:nowrap; }
        .quick-actions { display:flex; flex-wrap:wrap; gap:10px; margin-bottom:24px; }
        .quick-actions a { min-height:40px; padding:0 15px; display:inline-flex; align-items:center; gap:9px; border:1px solid #dce2d8; border-radius:6px; background:#fff; color:#153f31; font-size:11px; font-weight:700; text-decoration:none; }
        .quick-actions a:first-child { border-color:#153f31; background:#153f31; color:#fff; }
        .quick-actions a:hover { border-color:#b6c58a; }
        .metric-grid { display:grid; grid-template-columns:repeat(5,minmax(0,1fr)); gap:12px; }
        .metric-card { min-width:0; padding:18px; border:1px solid #e4e8df; border-radius:9px; background:#fff; text-decoration:none; box-shadow:0 5px 22px #1c2b2408; }
        .metric-card span { display:block; margin-bottom:12px; color:#68736b; font-size:11px; }
        .metric-card strong { display:block; color:#153f31; font-size:28px; line-height:1; }
        .metric-card small { display:block; margin-top:9px; color:#89928b; font-size:10px; }
        .metric-card:hover { border-color:#b6c58a; }
        .dashboard-columns { display:grid; grid-template-columns:minmax(0,1.25fr) minmax(280px,.75fr); gap:18px; margin-top:22px; align-items:start; }
        .dashboard-panel { min-width:0; padding:21px; border:1px solid #e4e8df; border-radius:10px; background:#fff; box-shadow:0 5px 22px #1c2b2408; }
        .panel-heading { display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:14px; }
        .panel-heading h2 { margin:0; font:600 20px 'Playfair Display',Georgia,serif; }
        .panel-heading a { color:#153f31; font-size:10px; font-weight:700; text-decoration:none; }
        .recent-place { display:flex; align-items:center; gap:12px; padding:12px 0; border-top:1px solid #edf0ea; }
        .recent-place:first-of-type { border-top:0; }
        .recent-thumb { width:50px; height:45px; flex:0 0 50px; display:grid; place-items:center; overflow:hidden; border-radius:6px; background:#e8eddf; color:#153f31; }
        .recent-thumb img { width:100%; height:100%; object-fit:cover; }
        .recent-place-copy { min-width:0; flex:1; }
        .recent-place-copy strong { display:block; overflow:hidden; color:#1c2b24; font-size:12px; text-overflow:ellipsis; white-space:nowrap; }
        .recent-place-copy small { display:block; margin-top:4px; color:#748078; font-size:10px; }
        .recent-place > a { color:#153f31; font-size:10px; font-weight:700; text-decoration:none; white-space:nowrap; }
        .attention-list { display:grid; gap:10px; }
        .attention-item { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:12px; border-radius:7px; background:#f6f7f2; color:#46564b; font-size:11px; text-decoration:none; }
        .attention-item strong { color:#153f31; font-size:16px; }
        .subscriber-list { display:grid; gap:0; }
        .subscriber-row { display:flex; justify-content:space-between; gap:10px; padding:11px 0; border-top:1px solid #edf0ea; font-size:11px; }
        .subscriber-row:first-child { border-top:0; }
        .subscriber-row span:first-child { overflow:hidden; color:#46564b; text-overflow:ellipsis; }
        .subscriber-row time { flex:0 0 auto; color:#89928b; font-size:10px; }
        .empty-note { margin:0; padding:15px 0; color:#748078; font-size:11px; }
        @media(max-width:1100px) { .metric-grid { grid-template-columns:repeat(3,minmax(0,1fr)); } }
        @media(max-width:820px) { .dashboard-columns { grid-template-columns:1fr; } }
        @media(max-width:700px) { .admin-page-content { padding:22px 16px 32px!important; }.dashboard-header { align-items:flex-start; flex-direction:column; gap:8px; }.dashboard-header h1 { font-size:31px; }.metric-grid { grid-template-columns:repeat(2,minmax(0,1fr)); gap:8px; }.metric-card { padding:15px; }.metric-card strong { font-size:24px; }.dashboard-panel { padding:17px; } }
        @media(max-width:360px) { .metric-grid { grid-template-columns:1fr; } }
    </style>
</head>
<body class="admin-body">
    @include('partials.admin-topbar')
    <div class="admin-shell">
        @include('partials.admin-sidebar')
        <main class="admin-page-content">
            <header class="dashboard-header">
                <div><p class="eyebrow">Your workspace</p><h1>Dashboard</h1><p>Welcome back, {{ auth()->user()->name }}. Here’s how your city guide is doing.</p></div>
                <time class="dashboard-date" datetime="{{ now()->toDateString() }}">{{ now()->format('l, F j, Y') }}</time>
            </header>

            <nav class="quick-actions" aria-label="Quick actions">
                <a href="{{ route('places') }}#add-place-title"><span aria-hidden="true">＋</span> Add a place</a>
                <a href="{{ route('admin.categories') }}"><span aria-hidden="true">◈</span> Manage categories</a>
                <a href="{{ route('admin.featured-profiles') }}"><span aria-hidden="true">◎</span> Manage people & businesses</a>
            </nav>

            <section class="metric-grid" aria-label="Website content overview">
                <a class="metric-card" href="{{ route('places') }}"><span>Places</span><strong>{{ $placeCount }}</strong><small>{{ $placesWithPhotosCount }} with photos</small></a>
                <a class="metric-card" href="{{ route('admin.categories') }}"><span>Categories</span><strong>{{ $categoryCount }}</strong><small>Homepage directory sections</small></a>
                <a class="metric-card" href="{{ route('admin.featured-profiles') }}"><span>People & businesses</span><strong>{{ $profileCount }}</strong><small>Featured directory profiles</small></a>
                <a class="metric-card" href="{{ route('newsletter.subscribers') }}"><span>Newsletter emails</span><strong>{{ $subscriberCount }}</strong><small>People who want updates</small></a>
                <a class="metric-card" href="{{ route('places') }}"><span>Places needing photos</span><strong>{{ $placesWithoutPhotosCount }}</strong><small>Help visitors recognize places</small></a>
            </section>

            <div class="dashboard-columns">
                <section class="dashboard-panel" aria-labelledby="recent-places-title">
                    <div class="panel-heading"><h2 id="recent-places-title">Recently added places</h2><a href="{{ route('places') }}">Manage places →</a></div>
                    @forelse ($recentPlaces as $place)
                        <div class="recent-place">
                            <div class="recent-thumb">
                                @if ($place->images->isNotEmpty())<img src="{{ $place->images->first()->path ? asset('storage/'.$place->images->first()->path) : $place->images->first()->url }}" alt="">
                                @else<span aria-hidden="true">✳</span>@endif
                            </div>
                            <div class="recent-place-copy"><strong>{{ $place->name }}</strong><small>{{ $place->category ? \Illuminate\Support\Str::headline($place->category) : 'Category not set' }}</small></div>
                            <a href="{{ route('places.edit', $place) }}">Edit</a>
                        </div>
                    @empty
                        <p class="empty-note">No places have been added yet.</p>
                    @endforelse
                </section>

                <div style="display:grid;gap:18px">
                    <section class="dashboard-panel" aria-labelledby="attention-title">
                        <div class="panel-heading"><h2 id="attention-title">Needs attention</h2><a href="{{ route('places') }}">Open places →</a></div>
                        <div class="attention-list">
                            <a class="attention-item" href="{{ route('places') }}"><span>Places without photos</span><strong>{{ $placesWithoutPhotosCount }}</strong></a>
                            <a class="attention-item" href="{{ route('places') }}"><span>Places without a category</span><strong>{{ $uncategorizedPlacesCount }}</strong></a>
                        </div>
                    </section>
                    <section class="dashboard-panel" aria-labelledby="subscribers-title">
                        <div class="panel-heading"><h2 id="subscribers-title">Latest subscribers</h2><a href="{{ route('newsletter.subscribers') }}">View all →</a></div>
                        @if ($recentSubscribers->isNotEmpty())
                            <div class="subscriber-list">
                                @foreach ($recentSubscribers as $subscriber)
                                    <div class="subscriber-row"><span>{{ $subscriber->email }}</span><time>{{ \Illuminate\Support\Carbon::parse($subscriber->subscribed_at)->format('M j') }}</time></div>
                                @endforeach
                            </div>
                        @else
                            <p class="empty-note">No newsletter signups yet.</p>
                        @endif
                    </section>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
