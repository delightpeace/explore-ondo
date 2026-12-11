<!doctype html>
<html lang="en">
<head>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Explore places in Ondo | Explore Ondo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css-explore-ondo.css') }}?v={{ md5_file(public_path('css-explore-ondo.css')) }}">
</head>
<body>
    <header class="topbar"><div class="topbar-inner"><a class="brand" href="{{ route('home') }}"><img class="brand-mark" src="{{ asset('ondo-sun-mark.svg') }}" alt=""><span>Explore Ondo</span></a><nav class="topbar-links" aria-label="Main navigation"><a href="{{ route('home') }}">Home</a><a href="{{ route('explore.index') }}">Places</a><a href="{{ route('explore.index', ['category' => 'events']) }}">Festivals</a><a href="{{ route('about-ondo') }}">About Ondo</a><a href="{{ route('people-businesses') }}">People & businesses</a></nav><a class="topbar-cta" href="{{ route('home') }}#newsletter">Stay connected ↗</a></div></header>
    <main class="content-width directory-page">
        @if ($selectedCategory)
            <a class="directory-back" href="{{ route('explore.index') }}">← Back to all places</a>
        @endif
        <h1 class="directory-title">{{ $selectedCategory ? $categories[$selectedCategory] : 'Explore all places' }}</h1>
        <form class="directory-search" method="get" action="{{ route('explore.index') }}">
            @if ($selectedCategory)<input type="hidden" name="category" value="{{ $selectedCategory }}">@endif
            <label class="sr-only" for="place-search">Search places</label><input id="place-search" type="search" name="q" value="{{ $search }}" placeholder="Search places, areas or services">
            <button class="directory-search-button" type="submit">Search</button>
        </form>
        @unless ($selectedCategory)
            <nav class="directory-filters" aria-label="Filter places by category"><a class="is-active" href="{{ route('explore.index') }}" aria-current="page">All places</a>@foreach ($categories as $slug => $label)<a href="{{ route('explore.index', ['category' => $slug]) }}">{{ $label }}</a>@endforeach</nav>
        @endunless
        @if ($selectedCategory === 'motor-parks')
            <section class="directory-feature" aria-labelledby="transport-title">
                <h2 id="transport-title">Motor parks & transport points</h2>
                <div class="directory-feature-grid">
                    @foreach ([['Ife Garage Motor Park', 'Ife Garage, Ondo City', 'A major transport hub serving routes towards Ile-Ife and other destinations. Confirm available services locally.'], ['Akure Motor Park', 'Ondo–Akure Road, Ondo City', 'A motor park serving travel from Ondo City towards Akure and other routes. Confirm available services locally.'], ['Oka Motor Park', 'Oka, Ondo City', 'A motor park and transport point serving the Oka area. Confirm routes and services locally.'], ['Bolorunduro Motor Park', 'Bolorunduro, Ondo East', 'A motor park and transport point serving Bolorunduro and nearby communities. Confirm routes and services locally.']] as [$park, $area, $description])
                        <article class="place-card">
                            <a class="place-image-placeholder" href="https://www.google.com/maps/search/?api=1&query={{ urlencode($park . ', ' . $area . ', Ondo, Nigeria') }}" target="_blank" rel="noopener noreferrer" aria-label="Find {{ $park }} on the map"><span>✳</span><small>Discover Ondo</small></a>
                            <div class="place-card-body"><p class="place-location">Motor parks & transport</p><h2>{{ $park }}</h2><p class="place-description">{{ $description }}</p><div class="place-card-actions"><a class="place-action" href="https://www.google.com/maps/search/?api=1&query={{ urlencode($park . ', ' . $area . ', Ondo, Nigeria') }}" target="_blank" rel="noopener noreferrer">Find on map <span>↗</span></a></div></div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
        <div class="directory-results"><span>{{ $places->total() }} {{ \Illuminate\Support\Str::plural('place', $places->total()) }}</span>@if ($search)<span>matching “{{ $search }}”</span>@endif</div>
        @if ($places->isNotEmpty())
            <div class="place-grid directory-grid">
                @foreach ($places as $place)
                    <article class="place-card">
                        @if ($place->images->isNotEmpty())
                            @php($coverImage = $place->images->first())
                            <a class="place-image-wrap" href="{{ route('explore.show', $place) }}"><img class="place-image" src="{{ $coverImage->path ? asset('storage/'.$coverImage->path) : $coverImage->url }}" alt="{{ $coverImage->label ?: $place->name }}" loading="lazy"></a>
                        @else
                            @if ($place->fallback_image_url)
                                <a class="place-image-wrap" href="{{ route('explore.show', $place) }}"><img class="place-image" src="{{ $place->fallback_image_url }}" alt="{{ $place->fallback_image_label }}" loading="lazy"></a>
                            @else
                                <a class="place-image-placeholder" href="{{ route('explore.show', $place) }}"><span>✳</span><small>Discover Ondo</small></a>
                            @endif
                        @endif
                        @php($mapDestination = $place->lat !== null && $place->lng !== null ? $place->lat.','.$place->lng : $place->name.', '.$place->address.', Ondo, Nigeria')
                        <div class="place-card-body"><p class="place-location">{{ $categories[$place->category] ?? 'Ondo City' }}</p><h2><a href="{{ route('explore.show', $place) }}">{{ $place->name }}</a></h2><p class="place-description">{{ \Illuminate\Support\Str::limit($place->description, 125) }}</p><div class="place-card-actions"><a class="place-action" href="{{ route('explore.show', $place) }}">View details <span>→</span></a><a class="place-action" href="https://www.google.com/maps/dir/?api=1&amp;destination={{ urlencode($mapDestination) }}" target="_blank" rel="noopener noreferrer">Directions ↗</a></div></div>
                    </article>
                @endforeach
            </div>
            @if ($places->lastPage() > 1)
                <nav class="directory-pagination" aria-label="Places pages">
                    @for ($page = 1; $page <= min(4, $places->lastPage()); $page++)
                        @if ($page === $places->currentPage())
                            <span class="is-current" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $places->url($page) }}" aria-label="Page {{ $page }}">{{ $page }}</a>
                        @endif
                    @endfor
                </nav>
            @endif
        @elseif (!in_array($selectedCategory, ['motor-parks', 'events'], true))
            <div class="empty-places"><span>✳</span><h3>No places found yet</h3><p>Try another category or search term, or check back as the city guide grows.</p><a class="text-link" href="{{ route('explore.index') }}">View all places →</a></div>
        @endif
        <aside class="people-promo"><div><p class="section-kicker">Stories behind the city</p><p>Meet notable people and discover businesses with roots in Ondo.</p></div><a class="text-link" href="{{ route('people-businesses') }}">Meet the people & businesses <span aria-hidden="true">→</span></a></aside>
    </main>
    @include('partials.public-footer')
</body>
</html>
