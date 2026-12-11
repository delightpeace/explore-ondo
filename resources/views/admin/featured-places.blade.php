<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>Featured destinations | Explore Ondo Admin</title>
    <link rel="stylesheet" href="{{ asset('css-admin-sidebar.css') }}?v={{ md5_file(public_path('css-admin-sidebar.css')) }}">
    <style>
        body { margin:0; background:#f6f7f2; color:#1c2b24; font:14px 'DM Sans',Arial,sans-serif; }
        .page-title { margin-bottom:22px; }.eyebrow { margin:0 0 8px; color:#7d8b48; font-size:10px; font-weight:700; letter-spacing:1.8px; text-transform:uppercase; }
        h1,h2,p { margin-top:0; }.page-title h1 { margin-bottom:7px; font:600 36px 'Playfair Display',Georgia,serif; }.page-title p:last-child,.panel-intro { color:#68736b; font-size:12px; line-height:1.7; }
        .notice { margin-bottom:16px; padding:12px 14px; border-radius:6px; background:#e8f1dd; color:#30552f; font-size:12px; }
        .featured-panel { padding:21px; border:1px solid #e4e8df; border-radius:10px; background:#fff; box-shadow:0 5px 22px #1c2b2408; }
        .featured-search { margin:0 0 14px; }
        .featured-search input { width:min(100%,520px); min-height:44px; padding:0 14px; border:1px solid #dce2d8; border-radius:7px; font:14px 'Inter',Arial,sans-serif; }
        .featured-search input:focus { border-color:#78905c; outline:3px solid #78905c2e; }
        .place-option[hidden] { display:none; }
        .search-empty { display:none; margin:0; padding:20px; color:#68736b; font-size:13px; }
        .selection-bar { position:sticky; top:8px; z-index:5; display:flex; align-items:center; justify-content:space-between; gap:16px; margin-bottom:17px; padding:13px 15px; border:1px solid #dce2d8; border-radius:7px; background:#fbfcf8; }
        .selection-bar p { margin:0; color:#566359; font-size:11px; }.selection-bar strong { color:#153f31; }
        .button { min-height:40px; padding:0 17px; border:0; border-radius:5px; background:#153f31; color:#fff; font:700 11px 'DM Sans',Arial,sans-serif; cursor:pointer; }.button:hover { background:#0e3024; }
        .place-options { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:12px; }
        .place-option { min-width:0; min-height:112px; display:flex; align-items:flex-start; gap:12px; padding:14px; border:1px solid #e4e8df; border-radius:8px; background:#fff; }
        .place-option:has(input:checked) { border-color:#82914f; background:#fbfcf6; box-shadow:inset 0 0 0 1px #82914f35; }
        .place-option input { width:17px; height:17px; flex:0 0 17px; margin:2px 0 0; accent-color:#153f31; }
        .option-copy { min-width:0; flex:1; }.option-copy strong { display:block; margin-bottom:5px; color:#1c2b24; font-size:12px; line-height:1.45; }.option-copy small { color:#748078; font-size:10px; }
        .option-photo { width:55px; height:55px; flex:0 0 55px; overflow:hidden; border-radius:6px; background:#e8eddf; }.option-photo img { width:100%; height:100%; object-fit:cover; }
        .form-error { margin:0 0 14px; color:#a33d35; font-size:11px; }
        @media(max-width:1000px) { .place-options { grid-template-columns:repeat(2,minmax(0,1fr)); } }
        @media(max-width:700px) { .admin-page-content { padding:22px 16px 32px!important; }.page-title h1 { font-size:31px; }.featured-panel { padding:14px; }.selection-bar { position:static; align-items:flex-start; flex-direction:column; }.place-options { grid-template-columns:1fr; } }
    </style>
</head>
<body>
    @include('partials.admin-topbar')
    <div class="admin-shell">
        @include('partials.admin-sidebar')
        <main class="admin-page-content">
            <header class="page-title"><p class="eyebrow">Homepage content</p><p>Choose up to six places to show in the homepage’s Popular Places section.</p></header>
            @if (session('status'))<div class="notice" role="status">{{ session('status') }}</div>@endif
            <section class="featured-panel">
                @if ($errors->any())<p class="form-error" role="alert">{{ $errors->first() }}</p>@endif
                <form method="post" action="{{ route('admin.featured-places.update') }}">
                    @csrf @method('put')
                    <div class="featured-search">
                        <input id="featured-place-search" type="search" aria-label="Search places" placeholder="Search places by name or category" autocomplete="off">
                    </div>
                    <div class="selection-bar"><p><strong>Selected:</strong> <span id="selected-count">{{ $places->where('is_featured', true)->count() }}</span> of 6 places</p><button class="button" type="submit">Save featured places</button></div>
                    <div class="place-options">
                        @forelse ($places as $place)
                            <label class="place-option">
                                <input type="checkbox" name="place_ids[]" value="{{ $place->id }}" @checked($place->is_featured)>
                                @if ($place->images->isNotEmpty())
                                    @php($image = $place->images->first())
                                    <span class="option-photo"><img src="{{ $image->path ? asset('storage/'.$image->path) : $image->url }}" alt="" loading="lazy"></span>
                                @else
                                    <span class="option-photo" aria-hidden="true"></span>
                                @endif
                                <span class="option-copy"><strong>{{ $place->name }}</strong><small>{{ $categories[$place->category] ?? 'Category not set' }}</small></span>
                            </label>
                        @empty
                            <p class="panel-intro">Add places first, then return here to select the homepage destinations.</p>
                        @endforelse
                    </div>
                    <p class="search-empty" id="featured-search-empty" role="status">No places match your search.</p>
                </form>
            </section>
        </main>
    </div>
    <script>
        const featuredChecks = [...document.querySelectorAll('.place-option input')];
        const selectedCount = document.getElementById('selected-count');
        const searchInput = document.getElementById('featured-place-search');
        const searchEmpty = document.getElementById('featured-search-empty');
        searchInput.addEventListener('input', () => {
            const query = searchInput.value.trim().toLocaleLowerCase();
            let visibleCount = 0;
            document.querySelectorAll('.place-option').forEach((card) => {
                const matches = card.textContent.toLocaleLowerCase().includes(query);
                card.hidden = !matches;
                if (matches) visibleCount++;
            });
            searchEmpty.style.display = visibleCount ? 'none' : 'block';
        });
        featuredChecks.forEach((checkbox) => checkbox.addEventListener('change', () => {
            const checked = featuredChecks.filter((item) => item.checked);
            if (checked.length > 6) {
                checkbox.checked = false;
                return;
            }
            selectedCount.textContent = checked.length;
        }));
    </script>
</body>
</html>
