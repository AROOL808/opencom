@php
    $storeName = $store->nama_toko ?? 'OpenCom';
    $accent = $store->warna_item ?? '#ed6756';
    $accent = preg_match('/^#[0-9a-fA-F]{6}$/', $accent) ? $accent : '#ed6756';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil Saya - {{ $storeName }}</title>
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
</head>
<body style="--accent: {{ $accent }}">
    <a class="skip-link" href="#main">Lewati ke profil</a>
    <header class="store-header">
        <div class="header-main page-width">
            <a class="brand" href="{{ route('home') }}">
                @if($store?->alamat_logo)
                    <img src="{{ $store->alamat_logo }}" alt="{{ $storeName }}">
                @else
                    {{ $storeName }}
                @endif
            </a>
            <form class="store-search" action="{{ route('search') }}" method="GET" role="search">
                <label class="sr-only" for="profile-search">Cari produk</label>
                <input id="profile-search" name="q" type="search" maxlength="200" placeholder="Cari produk di toko ini..." required>
                <button type="submit" aria-label="Cari produk"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/></svg></button>
            </form>
            <div class="header-actions">
                <a class="cart-link" href="{{ route('cart.index') }}" aria-label="Keranjang belanja"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M5 7h14l1 14H4L5 7Z"/><path d="M8 9V6a4 4 0 0 1 8 0v3"/></svg></a>
                <details class="account-menu">
                    <summary><span class="small-avatar">{{ mb_strtoupper(mb_substr($pengguna->nama_user, 0, 1)) }}</span><span>Akun</span></summary>
                    <div class="account-dropdown">
                        <a style="display:flex;align-items:center" href="{{ route('profile.edit') }}" aria-current="page"><svg width="16" height="16" style="width:16px;height:16px;flex-shrink:0;margin-right:8px;color:#6b7280" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true"><circle cx="12" cy="7" r="4"/><path stroke-linecap="round" stroke-linejoin="round" d="M4 21v-2a8 8 0 0 1 16 0v2"/></svg>Profil Saya</a>
                        <a href="{{ route('orders.index') }}">Pesanan Saya</a>
                        <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit">Keluar</button></form>
                    </div>
                </details>
            </div>
        </div>
    </header>

    <main id="main" class="page-width profile-page">
        <nav class="breadcrumb" aria-label="Breadcrumb"><a href="{{ route('home') }}">Beranda</a><span aria-hidden="true">/</span><span aria-current="page">Akun Saya</span></nav>
        <div class="profile-layout">
            <aside class="profile-sidebar panel">
                <div class="buyer-card"><span class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($pengguna->nama_user, 0, 1)) }}</span><div><strong>{{ $pengguna->nama_user }}</strong><span>Akun Google</span></div></div>
                <nav class="profile-nav" aria-label="Menu akun">
                    <a class="active" href="{{ route('profile.edit') }}" aria-current="page"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="7" r="4"/><path d="M4 22v-3a8 8 0 0 1 16 0v3"/></svg>Profil Saya</a>
                    <a href="{{ route('orders.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="m12 2 9 5v10l-9 5-9-5V7l9-5Zm0 10 9-5M3 7l9 5v10M7 4.8l9 5v6"/></svg>Pesanan Saya</a>
                </nav>
                <form class="sidebar-logout" action="{{ route('logout') }}" method="POST">@csrf<button type="submit"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M10 4H4v16h6M8 12h13m-5-5 5 5-5 5"/></svg>Keluar</button></form>
            </aside>

            <section class="profile-content" aria-labelledby="profile-title">
                <h1 id="profile-title">Profil Saya</h1>
                <p class="intro">Kelola informasi pribadi dan alamat pengiriman Anda.</p>
                @if(session('success'))
                    <div class="notice success" role="status">{{ session('success') }}</div>
                @endif
                @if($errors->any())
                    <div class="notice error-summary" role="alert" tabindex="-1">
                        <strong>Perubahan belum disimpan.</strong>
                        <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif
                <form class="panel profile-form" action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-body">
                        <fieldset>
                            <legend><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="7" r="4"/><path d="M4 22v-3a8 8 0 0 1 16 0v3"/></svg>Informasi Pribadi</legend>
                            <div class="personal-grid">
                                @foreach([
                                    ['name' => 'nama_user', 'label' => 'Nama Lengkap', 'type' => 'text', 'max' => 255, 'autocomplete' => 'name'],
                                    ['name' => 'username', 'label' => 'Username', 'type' => 'text', 'max' => 50, 'autocomplete' => 'username'],
                                    ['name' => 'no_telepon', 'label' => 'Nomor Telepon / WhatsApp', 'type' => 'tel', 'max' => 20, 'autocomplete' => 'tel'],
                                ] as $field)
                                    <div class="form-field">
                                        <label for="{{ $field['name'] }}">{{ $field['label'] }}</label>
                                        <input id="{{ $field['name'] }}" name="{{ $field['name'] }}" type="{{ $field['type'] }}" value="{{ old($field['name'], $pengguna->{$field['name']}) }}" maxlength="{{ $field['max'] }}" autocomplete="{{ $field['autocomplete'] }}" required @if($errors->has($field['name'])) aria-invalid="true" aria-describedby="{{ $field['name'] }}-error" @endif>
                                        @error($field['name'])<p class="field-error" id="{{ $field['name'] }}-error">{{ $message }}</p>@enderror
                                    </div>
                                @endforeach
                                <div class="form-field">
                                    <label for="email">Email Google</label>
                                    <input id="email" type="email" value="{{ $pengguna->email }}" readonly aria-describedby="email-hint">
                                    <p class="field-hint" id="email-hint">Email terhubung dengan akun Google dan tidak dapat diubah di sini.</p>
                                </div>
                            </div>
                        </fieldset>
                        <fieldset class="address-section">
                            <legend><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>Alamat Pengiriman</legend>
                            <p class="section-description">Alamat ini digunakan sebagai tujuan pengiriman utama.</p>
                            <div id="alamat">
                @php
                    $addressFields = [
                        ['name' => 'nama_jalan', 'label' => 'Nama Jalan dan Nomor Rumah', 'placeholder' => 'Contoh: Jl. Contoh No. 12, Blok A', 'max' => 255, 'autocomplete' => 'address-line1'],
                        ['name' => 'rt', 'label' => 'RT (opsional)', 'placeholder' => 'Contoh: 002', 'max' => 3, 'pattern' => '[0-9]{1,3}'],
                        ['name' => 'rw', 'label' => 'RW (opsional)', 'placeholder' => 'Contoh: 003', 'max' => 3, 'pattern' => '[0-9]{1,3}'],
                        ['name' => 'kelurahan', 'label' => 'Kelurahan / Desa', 'placeholder' => 'Contoh: Kahuripan', 'max' => 100],
                        ['name' => 'kecamatan', 'label' => 'Kecamatan', 'placeholder' => 'Contoh: Tawang', 'max' => 100],
                        ['name' => 'kota', 'label' => 'Kota / Kabupaten', 'placeholder' => 'Contoh: Kota Tasikmalaya', 'max' => 100, 'autocomplete' => 'address-level2'],
                        ['name' => 'provinsi', 'label' => 'Provinsi', 'placeholder' => 'Contoh: Jawa Barat', 'max' => 100, 'autocomplete' => 'address-level1'],
                        ['name' => 'kode_pos', 'label' => 'Kode Pos', 'placeholder' => 'Contoh: 46115', 'max' => 5, 'pattern' => '[0-9]{5}', 'autocomplete' => 'postal-code'],
                    ];
                @endphp


                                @foreach($addressFields as $field)
                                    <div class="form-field" style="margin-top: 18px">
                                        <label for="{{ $field['name'] }}">{{ $field['label'] }}</label>
                                        <input type="text" id="{{ $field['name'] }}" name="{{ $field['name'] }}" value="{{ old($field['name'], $address[$field['name']]) }}" maxlength="{{ $field['max'] }}" placeholder="{{ $field['placeholder'] }}"
                                            @if(!in_array($field['name'], ['rt', 'rw'])) required @endif
                                            @if(isset($field['autocomplete'])) autocomplete="{{ $field['autocomplete'] }}" @endif
                                            @if(isset($field['pattern'])) inputmode="numeric" pattern="{{ $field['pattern'] }}" @endif
                                            @if($errors->has($field['name'])) aria-invalid="true" aria-describedby="{{ $field['name'] }}-error" @endif>
                                        @error($field['name'])<p class="field-error" id="{{ $field['name'] }}-error">{{ $message }}</p>@enderror
                                    </div>
                                @endforeach
                            </div>
                        </fieldset>
                    </div>
                    <div class="form-actions"><a class="button secondary" href="{{ route('profile.edit') }}">Batal</a><button class="button primary" type="submit">Simpan Perubahan</button></div>
                </form>
            </section>
        </div>
    </main>
</body>
</html>
