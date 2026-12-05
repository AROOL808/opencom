@php
    // Ambil data konfigurasi dari database
    $konfig = \App\Models\Konfigurasi::first();
    
    // Set fallback default jika kosong
    $fontName = $konfig->alamat_font ?? 'Inter';
    $primaryColor = $konfig->warna_item ?? '#4F46E5';
    $navColor = $konfig->warna_navigator ?? '#ffffff';
    $bgColor = $konfig->warna_background ?? '#f9fafb';
    $textColor = $konfig->warna_font ?? '#1f2937';
    $namaToko = $konfig->nama_toko ?? 'OpenCom.';
    $alamat = $konfig->alamat_toko ?? '-';
@endphp@php
    // Ambil data konfigurasi dari database
    $konfig = \App\Models\Konfigurasi::first();
    
    // Set fallback default jika kosong
    $fontName = $konfig->alamat_font ?? 'Inter';
    $primaryColor = $konfig->warna_item ?? '#4F46E5';
    $navColor = $konfig->warna_navigator ?? '#ffffff';
    $bgColor = $konfig->warna_background ?? '#f9fafb';
    $textColor = $konfig->warna_font ?? '#1f2937';
    $namaToko = $konfig->nama_toko ?? 'OpenCom.';
    $alamat = $konfig->alamat_toko ?? '-';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lengkapi Profil - OpenCom</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"{{ $fontName }}"', 'sans-serif'],
                    },
                    colors: {
                        primary: '{{ $primaryColor }}',
                        customBg: '{{ $bgColor }}',
                        customNav: '{{ $navColor }}',
                        customText: '{{ $textColor }}'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center py-10">

    <div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-lg">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Lengkapi Profil Anda</h1>
            <p class="text-gray-500 text-sm">Satu langkah lagi untuk menyelesaikan registrasi</p>
        </div>

        <form action="{{ route('register.complete.post') }}" method="POST" class="space-y-5">
            @csrf
            
            <!-- Email (Readonly) -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" value="{{ session('register_email') }}" readonly class="w-full px-4 py-2 bg-gray-100 border border-gray-300 text-gray-500 rounded-lg outline-none cursor-not-allowed">
            </div>

            <!-- Username dengan Validasi Error -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Username Unik</label>
                <input type="text" name="username" value="{{ old('username') }}" required class="w-full px-4 py-2 border {{ $errors->has('username') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-primary focus:border-primary outline-none transition" placeholder="contoh_user123">
                @error('username')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <!-- Nama User -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="nama_user" value="{{ old('nama_user', session('register_name')) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary outline-none transition">
            </div>

            <!-- Nomor Telepon -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">No. Telepon / WhatsApp</label>
                <input type="tel" name="no_telepon" value="{{ old('no_telepon') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary outline-none transition" placeholder="081234567890">
            </div>

            <fieldset class="space-y-4 border-t border-gray-200 pt-4">
                <legend class="px-1 text-base font-semibold text-gray-900">Alamat Pengiriman</legend>
                <p class="text-sm text-gray-500">Isi setiap bagian alamat di bawah ini. RT dan RW boleh dikosongkan jika tidak ada.</p>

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
                    <div>
                        <label for="{{ $field['name'] }}" class="block text-sm font-medium text-gray-700 mb-1">{{ $field['label'] }}</label>
                        <input type="text" id="{{ $field['name'] }}" name="{{ $field['name'] }}"
                            value="{{ old($field['name']) }}" maxlength="{{ $field['max'] }}"
                            placeholder="{{ $field['placeholder'] }}"
                            @if(!in_array($field['name'], ['rt', 'rw'])) required @endif
                            @if(isset($field['autocomplete'])) autocomplete="{{ $field['autocomplete'] }}" @endif
                            @if(isset($field['pattern'])) inputmode="numeric" pattern="{{ $field['pattern'] }}" @endif
                            @if($errors->has($field['name'])) aria-invalid="true" aria-describedby="{{ $field['name'] }}-error" @endif
                            class="w-full px-4 py-2 border {{ $errors->has($field['name']) ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:ring-primary focus:border-primary outline-none transition">
                        @error($field['name'])
                            <p id="{{ $field['name'] }}-error" class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                @endforeach
            </fieldset>
            
            <button type="submit" class="w-full block text-center bg-primary text-white font-semibold py-2.5 rounded-lg hover:bg-indigo-700 transition mt-2">
                Simpan & Selesaikan Pendaftaran
            </button>
        </form>
    </div>

</body>
</html>
