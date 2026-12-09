<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>Dashboard | Explore Ondo Admin</title>
    <link rel="stylesheet" href="{{ asset('css-admin-sidebar.css') }}?v={{ md5_file(public_path('css-admin-sidebar.css')) }}">
    <style>
        .dashboard-header { display:flex; justify-content:space-between; align-items:flex-end; gap:20px; margin-bottom:24px; }
        .eyebrow { margin:0 0 8px; color:#7d8b48; font-size:10px; font-weight:700; letter-spacing:1.8px; text-transform:uppercase; }
        .dashboard-header h1 { margin:0 0 7px; font:600 36px 'Playfair Display',Georgia,serif; }
        .dashboard-header p:last-child { margin:0; color:#68736b; font-size:13px; }
        .dashboard-date { color:#68736b; font-size:11px; white-space:nowrap; }
        .quick-actions { display:flex; flex-wrap:wrap; gap:9px; margin-bottom:22px; }
        .quick-actions a { min-height:39px; padding:0 14px; display:inline-flex; align-items:center; gap:8px; border:1px solid #dce2d8; border-radius:6px; background:#fff; color:#153f31; font-size:11px; font-weight:700; text-decoration:none; }
        .quick-actions a:first-child { border-color:#153f31; background:#153f31; color:#fff; }
        .quick-actions a:hover { border-color:#aebc7b; }
        .metric-grid { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:12px; }
        .metric-card { min-width:0; min-height:136px; padding:18px; border:1px solid #e4e8df; border-radius:9px; background:#fff; text-decoration:none; box-shadow:0 5px 22px #1c2b2408; }
        .metric-card span { display:block; margin-bottom:13px; color:#68736b; font-size:11px; }
        .metric-card strong { display:block; color:#153f31; font-size:29px; line-height:1; }
        .metric-card small { display:block; margin-top:10px; color:#89928b; font-size:10px; line-height:1.5; }
        .metric-card:hover { border-color:#b6c58a; }
        .dashboard-columns { display:grid; grid-template-columns:minmax(0,1.25fr) minmax(270px,.75fr); gap:17px; margin-top:18px; align-items:stretch; }
        .dashboard-panel { min-width:0; padding:20px; border:1px solid #e4e8df; border-radius:10px; background:#fff; box-shadow:0 5px 22px #1c2b2408; }
        .panel-heading { display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:15px; }
        .panel-heading h2 { margin:0; font:600 20px 'Playfair Display',Georgia,serif; }
        .panel-heading a { color:#153f31; font-size:10px; font-weight:700; text-decoration:none; }
        .panel-note { margin:-8px 0 15px; color:#758078; font-size:10px; line-height:1.6; }
        .chart { height:150px; display:grid; grid-template-columns:repeat(7,minmax(0,1fr)); gap:10px; align-items:end; padding-top:8px; border-bottom:1px solid #e9ede5; }
        .chart-day { height:100%; display:flex; align-items:center; flex-direction:column; justify-content:flex-end; gap:7px; color:#7a857d; font-size:9px; }
        .chart-bar-space { width:100%; height:112px; display:flex; align-items:flex-end; justify-content:center; }
        .chart-bar { width:min(28px,70%); min-height:3px; border-radius:5px 5px 0 0; background:#153f31; }
        .chart-day small { margin-bottom:8px; font-size:9px; }
        .place-rank-list, .activity-list { display:grid; gap:0; }
        .place-rank, .activity-row { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:12px 0; border-top:1px solid #edf0ea; }
        .place-rank:first-child, .activity-row:first-child { border-top:0; }
        .place-rank strong, .activity-copy strong { display:block; overflow:hidden; color:#25352b; font-size:11px; text-overflow:ellipsis; white-space:nowrap; }
        .place-rank small, .activity-copy small { display:block; margin-top:4px; color:#89928b; font-size:10px; }
        .place-rank > span { flex:0 0 auto; padding:6px 8px; border-radius:99px; background:#eff3e5; color:#31533a; font-size:10px; font-weight:700; }
        .activity-row { align-items:flex-start; }
        .activity-icon { width:28px; height:28px; flex:0 0 28px; display:grid; place-items:center; border-radius:50%; background:#eff3e5; color:#31533a; font-size:13px; }
        .activity-copy { min-width:0; flex:1; }
        .activity-copy a { color:inherit; text-decoration:none; }
        .activity-copy a:hover { color:#153f31; text-decoration:underline; }
        .activity-row time { flex:0 0 auto; color:#89928b; font-size:9px; white-space:nowrap; }
        .empty-note { margin:0; padding:12px 0; color:#748078; font-size:11px; line-height:1.7; }
        .dashboard-footer-links { display:flex; flex-wrap:wrap; gap:10px 18px; margin-top:16px; padding-top:14px; border-top:1px solid #edf0ea; }
        .dashboard-footer-links a { color:#153f31; font-size:10px; font-weight:700; text-decoration:none; }
        @media(max-width:1100px) { .metric-grid { grid-template-columns:repeat(2,minmax(0,1fr)); } }
        @media(max-width:820px) { .dashboard-columns { grid-template-columns:1fr; } }
        @media(max-width:700px) { .admin-page-content { padding:22px 16px 32px!important; }.dashboard-header { align-items:flex-start; flex-direction:column; gap:8px; }.dashboard-header h1 { font-size:31px; }.metric-grid { gap:8px; }.metric-card { min-height:125px; padding:15px; }.metric-card strong { font-size:25px; }.dashboard-panel { padding:16px; } }
        @media(max-width:380px) { .metric-grid { grid-template-columns:1fr; } }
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
                <a href="{{ route('admin.featured-places') }}"><span aria-hidden="true">★</span> Choose featured destinations</a>
                <a href="{{ route('admin.categories') }}"><span aria-hidden="true">◈</span> Manage categories</a>
                <a href="{{ route('admin.featured-profiles') }}"><span aria-hidden="true">◎</span> People & businesses</a>
            </nav>

            <section class="metric-grid" aria-label="Website statistics">
                <a class="metric-card" href="{{ route('places') }}"><span>Total Places</span><strong>{{ number_format($placeCount) }}</strong><small>{{ $placesWithPhotosCount }} with photos · {{ $placesWithoutPhotosCount }} need photos</small></a>
                <article class="metric-card"><span>Total Visitors</span><strong>{{ number_format($visitorCount) }}</strong><small>Unique browser sessions recorded since tracking began</small></article>
                <article class="metric-card"><span>Messages</span><strong>{{ $messageCount === null ? '—' : number_format($messageCount) }}</strong><small>{{ $messageCount === null ? 'No website message inbox is connected yet' : 'Website assistance messages' }}</small></article>
                <article class="metric-card"><span>Admin Users</span><strong>{{ number_format($adminCount) }}</strong><small>Approved administrator accounts</small></article>
            </section>

            <div class="dashboard-columns">
                <section class="dashboard-panel" aria-labelledby="visitor-analytics-title">
                    <div class="panel-heading"><h2 id="visitor-analytics-title">Visitor analytics</h2><span style="color:#748078;font-size:10px">Last 7 days</span></div>
                    <p class="panel-note">Daily unique browser sessions. Admin visits and search engine bots are excluded.</p>
                    <div class="chart" role="img" aria-label="Visitor trend over the last seven days">
                        @foreach ($visitorTrend as $day)
                            <div class="chart-day" title="{{ $day['date'] }}: {{ $day['visitors'] }} visitors">
                                <div class="chart-bar-space"><span class="chart-bar" style="height:{{ $day['height'] }}%;opacity:{{ $day['visitors'] ? 1 : '.22' }}"></span></div>
                                <small>{{ $day['label'] }}</small>
                            </div>
                        @endforeach
                    </div>
                </section>
                <section class="dashboard-panel" aria-labelledby="popular-places-title">
                    <div class="panel-heading"><h2 id="popular-places-title">Most viewed places</h2><a href="{{ route('admin.featured-places') }}">Feature places →</a></div>
                    <p class="panel-note">Place detail page visits since analytics began.</p>
                    @if ($popularPlaces->isNotEmpty())
                        <div class="place-rank-list">
                            @foreach ($popularPlaces as $place)
                                <div class="place-rank"><div><strong>{{ $place->name }}</strong><small>Place details opened</small></div><span>{{ number_format($place->views) }} views</span></div>
                            @endforeach
                        </div>
                    @else
                        <p class="empty-note">Place views will appear here as visitors open destination pages.</p>
                    @endif
                </section>
            </div>

            <div class="dashboard-columns">
                <section class="dashboard-panel" aria-labelledby="recent-activities-title">
                    <div class="panel-heading"><h2 id="recent-activities-title">Recent activities</h2><a href="{{ route('places') }}">Manage places →</a></div>
                    @if ($recentActivities->isNotEmpty())
                        <div class="activity-list">
                            @foreach ($recentActivities as $activity)
                                <div class="activity-row"><span class="activity-icon" aria-hidden="true">{{ $activity['title'] === 'New place added' ? '＋' : '✉' }}</span><div class="activity-copy"><strong>{{ $activity['title'] }}</strong><small><a href="{{ $activity['url'] }}">{{ $activity['detail'] }}</a></small></div><time datetime="{{ $activity['time']->toIso8601String() }}">{{ $activity['time']->diffForHumans() }}</time></div>
                            @endforeach
                        </div>
                    @else
                        <p class="empty-note">New place additions and newsletter signups will appear here.</p>
                    @endif
                </section>
                <section class="dashboard-panel" aria-labelledby="guide-snapshot-title">
                    <div class="panel-heading"><h2 id="guide-snapshot-title">Guide snapshot</h2></div>
                    <div class="place-rank-list">
                        <div class="place-rank"><div><strong>Categories</strong><small>Homepage directory sections</small></div><span>{{ $categoryCount }}</span></div>
                        <div class="place-rank"><div><strong>Featured destinations</strong><small>Shown in Popular Places</small></div><span>{{ $featuredPlaceCount }}</span></div>
                        <div class="place-rank"><div><strong>People & businesses</strong><small>Featured profiles</small></div><span>{{ $profileCount }}</span></div>
                        <div class="place-rank"><div><strong>Newsletter subscribers</strong><small>Readers signed up for updates</small></div><span>{{ number_format($subscriberCount) }}</span></div>
                    </div>
                    <div class="dashboard-footer-links"><a href="{{ route('newsletter.subscribers') }}">View newsletter signups →</a><a href="{{ route('admin.featured-places') }}">Edit Popular Places →</a></div>
                </section>
            </div>
        </main>
    </div>
</body>
</html>
