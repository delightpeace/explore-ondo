<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>Profile & settings | Explore Ondo Admin</title>
    <link rel="stylesheet" href="{{ asset('css-admin-sidebar.css') }}?v={{ md5_file(public_path('css-admin-sidebar.css')) }}">
    <style>
        .profile-page { max-width: 900px; }
        .profile-page h1 { margin: 0 0 8px; font: 700 36px Georgia, serif; }
        .profile-page .intro { color: #68736b; font-size: 13px; }
        .profile-panel { margin-top: 22px; padding: 24px; border: 1px solid #e4e8df; border-radius: 10px; background: #fff; }
        .profile-panel h2 { margin: 0 0 6px; font: 600 22px Georgia, serif; }
        .profile-panel > p { color: #68736b; font-size: 12px; }
        .profile-form-grid { display: grid; grid-template-columns: 150px minmax(0, 1fr); gap: 24px; align-items: start; }
        .profile-photo-preview { width: 112px; height: 112px; display: grid; place-items: center; overflow: hidden; border-radius: 50%; background: #d7e889; color: #153f31; font: 48px Georgia, serif; }
        .profile-photo-preview img { width: 100%; height: 100%; object-fit: cover; }
        .profile-field { margin: 14px 0; }
        .profile-field label { display: block; margin-bottom: 6px; font-size: 12px; font-weight: 700; }
        .profile-field input { width: 100%; min-height: 42px; padding: 10px 12px; border: 1px solid #dce2d8; border-radius: 6px; }
        .profile-save { min-height: 42px; padding: 0 18px; border: 0; border-radius: 6px; background: #153f31; color: white; font-weight: 700; cursor: pointer; }
        .profile-notice { margin: 16px 0; padding: 12px 14px; border-radius: 7px; background: #e8f1dd; color: #30552f; }
        .profile-error { color: #a33d35; font-size: 11px; }
        @media(max-width:650px) { .profile-form-grid { grid-template-columns: 1fr; } .profile-page h1 { font-size: 30px; } .profile-panel { padding: 18px; } }
    </style>
</head>
<body class="admin-body">
    @include('partials.admin-topbar')
    <div class="admin-shell">
        @include('partials.admin-sidebar')
        <main class="admin-page-content">
            <div class="profile-page">
                <h1>Profile & settings</h1>
                <p class="intro">Manage your administrator details, profile picture and password.</p>
                @if (session('status'))<div class="profile-notice" role="status">{{ session('status') }}</div>@endif

                <section class="profile-panel" aria-labelledby="edit-profile-heading">
                    <h2 id="edit-profile-heading">Edit profile</h2>
                    <p>Update your name, email address and profile picture.</p>
                    <form method="post" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data">
                        @csrf @method('PUT')
                        <div class="profile-form-grid">
                            <div id="photo">
                                <div class="profile-photo-preview">
                                    @if ($user->profile_photo_path)
                                        <img src="{{ asset('storage/'.$user->profile_photo_path) }}" alt="Current profile picture">
                                    @else
                                        {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                                    @endif
                                </div>
                                <div class="profile-field"><label for="profile_photo">Profile picture</label><input id="profile_photo" type="file" name="profile_photo" accept="image/jpeg,image/png,image/webp">@error('profile_photo')<span class="profile-error">{{ $message }}</span>@enderror</div>
                            </div>
                            <div>
                                <div class="profile-field"><label for="name">Name</label><input id="name" name="name" value="{{ old('name', $user->name) }}" required>@error('name')<span class="profile-error">{{ $message }}</span>@enderror</div>
                                <div class="profile-field"><label for="email">Email address</label><input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>@error('email')<span class="profile-error">{{ $message }}</span>@enderror</div>
                                <button class="profile-save" type="submit">Save profile</button>
                            </div>
                        </div>
                    </form>
                </section>

                <section class="profile-panel" id="settings" aria-labelledby="settings-heading">
                    <h2 id="settings-heading">Settings</h2>
                    <p>Change your administrator password.</p>
                    <form method="post" action="{{ route('admin.profile.password') }}">
                        @csrf @method('PUT')
                        <div class="profile-field"><label for="current_password">Current password</label><input id="current_password" type="password" name="current_password" required autocomplete="current-password">@error('current_password')<span class="profile-error">{{ $message }}</span>@enderror</div>
                        <div class="profile-field"><label for="password">New password</label><input id="password" type="password" name="password" required autocomplete="new-password">@error('password')<span class="profile-error">{{ $message }}</span>@enderror</div>
                        <div class="profile-field"><label for="password_confirmation">Confirm new password</label><input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"></div>
                        <button class="profile-save" type="submit">Update password</button>
                    </form>
                </section>
            </div>
        </main>
    </div>
</body>
</html>
