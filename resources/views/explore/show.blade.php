<!doctype html>
<html lang="en">
<head>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $place->name }} | Explore Ondo</title>
    <meta name="description" content="{{ \Illuminate\Support\Str::limit($place->description, 155) }}">
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css-explore-ondo.css') }}?v={{ md5_file(public_path('css-explore-ondo.css')) }}">
</head>
<body>
    <header class="topbar"><div class="topbar-inner"><a class="brand" href="{{ route('home') }}"><img class="brand-mark" src="{{ asset('ondo-sun-mark.svg') }}" alt=""><span>Explore Ondo</span></a><nav class="topbar-links" aria-label="Main navigation"><a href="{{ route('home') }}">Home</a><a href="{{ route('explore.index') }}">Places</a><a href="{{ route('explore.index', ['category' => 'events']) }}">Festivals</a><a href="{{ route('about-ondo') }}">About Ondo</a><a href="{{ route('people-businesses') }}">People & businesses</a></nav><a class="topbar-cta" href="{{ route('home') }}#newsletter">Stay connected ↗</a></div></header>
    <main class="content-width detail-page">
        <a class="text-link back-link" href="{{ route('explore.index') }}">← Back to places</a>
        <article class="place-detail">
            <div class="detail-gallery">
                @forelse ($place->images as $image)
                    <img src="{{ $image->path ? asset('storage/'.$image->path) : $image->url }}" alt="{{ $image->label ?: $place->name }}" loading="lazy">
                @empty
                    @if ($place->fallback_image_url)
                        <img src="{{ $place->fallback_image_url }}" alt="{{ $place->fallback_image_label }}" loading="lazy">
                    @else
                        <div class="place-image-placeholder"><span>✳</span><small>Discover Ondo</small></div>
                    @endif
                @endforelse
            </div>
            <div class="detail-copy">
                <p class="section-kicker">{{ $categoryName ?? 'Discover Ondo City' }}</p>
                <h1>{{ $place->name }}</h1>
                <p class="detail-address">⌖ {{ $place->address }}</p>
                <div class="detail-description">{{ $place->description }}</div>
            </div>
        </article>
        @php($mapDestination = $place->lat !== null && $place->lng !== null ? $place->lat.','.$place->lng : $place->name.', '.$place->address.', Ondo, Nigeria')
        <section class="place-directions" aria-labelledby="directions-title">
            <div class="directions-copy">
                <p class="section-kicker">GETTING HERE</p>
                <h2 id="directions-title">Find your way to {{ $place->name }}</h2>
                <p>Use Google Maps for a route from your current location.</p>
                <span class="directions-address">⌖ {{ $place->address }}</span>
            </div>
            <div class="directions-actions">
                <a class="button" href="https://www.google.com/maps/dir/?api=1&amp;destination={{ urlencode($mapDestination) }}" target="_blank" rel="noopener noreferrer">Get directions <span aria-hidden="true">↗</span></a>
                <a class="text-link" href="https://www.google.com/maps/search/?api=1&amp;query={{ urlencode($mapDestination) }}" target="_blank" rel="noopener noreferrer">Open place in Google Maps</a>
            </div>
        </section>
    </main>
    @include('partials.public-footer')
</body>
</html>
