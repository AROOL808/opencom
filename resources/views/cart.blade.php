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
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Keranjang Belanja - OpenCom</title>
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
    <style>
        /* Menghilangkan panah bawaan browser pada input number agar tampilan tetap rapi */
        input[type="number"].no-spinner::-webkit-inner-spin-button,
        input[type="number"].no-spinner::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        input[type="number"].no-spinner {
            -moz-appearance: textfield;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased flex flex-col min-h-screen">

    <!-- Header / Navbar Sederhana -->
    <header class="bg-customNav shadow-sm sticky top-0 z-50 py-2">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-auto">
                
                <!-- Logo Dinamis -->
                <div class="flex-shrink-0 flex items-center cursor-pointer">
                    <a href="{{ route('home') }}">
                        @if($konfig && $konfig->alamat_logo)
                            <!-- Menampilkan Gambar Logo jika URL diisi -->
                            <img src="{{ $konfig->alamat_logo }}" alt="{{ $namaToko }}" class="h-20 w-auto object-contain">
                        @else
                            <!-- Fallback Teks jika Logo kosong -->
                            <span class="text-2xl font-bold text-primary tracking-tight">{{ $namaToko }}</span>
                        @endif
                    </a>
                </div>
                <!-- Nav Menu (Desktop) -->
                <nav class="hidden md:flex space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-900 font-medium hover:text-primary transition">Beranda</a>
                </nav>
                <!-- Cart & Login Button -->
                <div class="flex items-center space-x-4">
                    <a href="{{ route('cart.index') }}" class="text-gray-500 hover:text-gray-900 transition relative">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        @if(isset($cartCount) && $cartCount > 0)
                            <span class="absolute -top-1 -right-2 bg-red-500 text-white text-xs font-bold px-1.5 py-0.5 rounded-full">{{ $cartCount }}</span>
                        @endif
                    </a>

                    @if(session('user_logged_in'))
                    <!-- Area Dropdown Akun -->
                    <div class="relative">
                        <button onclick="toggleUserDropdown()" type="button" class="flex items-center focus:outline-none">
                            <div class="w-10 h-10 rounded-full bg-primary text-white flex items-center justify-center font-bold text-lg uppercase shadow-sm border border-indigo-200 hover:opacity-90 transition">
                                {{ strtoupper(substr(session('username'), 0, 1)) }}
                            </div>
                        </button>

                        <!-- Menu Dropdown -->
                        <div id="userDropdownMenu" class="hidden absolute right-0 mt-2 w-48 bg-white border border-gray-100 rounded-xl shadow-lg py-1 z-50">
                            <div class="px-4 py-2 border-b border-gray-100">
                                <p class="text-xs text-gray-400">Masuk sebagai</p>
                                <p class="text-sm font-semibold text-gray-800 truncate">{{ session('username') }}</p>
                            </div>
                            
                            <!-- OPSI BARU: Pesanan Saya -->
                            <a href="{{ route('orders.index') }}" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition flex items-center">
                                <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 11h14l1 12H4L5 11z"></path></svg>
                                Pesanan Saya
                            </a>

                            <!-- Logout -->
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                    @else
                    <div class="hidden md:flex items-center space-x-3">
                        <a href="{{ route('login') }}" class="bg-primary text-white px-4 py-2 rounded-lg font-medium hover:bg-indigo-700 transition">Masuk</a>
                        <a href="{{ route('register') }}" class="text-black px-4 py-2 rounded-lg font-medium hover:bg-black hover:text-white border-2 border-black transition">Daftar</a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </header>

    <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 w-full">
        <h1 class="text-2xl font-bold mb-8">Keranjang Belanja Anda</h1>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-6 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if(count($cartItems) > 0)
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- SISI KIRI: Daftar Item -->
                <div class="lg:w-2/3 space-y-4">
                    @foreach($cartItems as $item)
                        @php
                            $stok = (int) $item->product->stok;
                            $qty = min((int) $item->jumlah, max($stok, 1));
                        @endphp

                        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex flex-col sm:flex-row items-center gap-6">
                            
                            <!-- Foto Produk -->
                            <img src="{{ asset('storage/products/' . $item->product->alamat_foto) }}" alt="{{ $item->product->nama_produk }}" class="w-24 h-24 object-cover rounded-xl bg-gray-100">
                            
                            <!-- Info Produk -->
                            <div class="flex-grow text-center sm:text-left">
                                <h3 class="text-lg font-bold text-gray-900">{{ $item->product->nama_produk }}</h3>
                                <p class="text-primary font-semibold mt-1">Rp {{ number_format($item->product->harga, 0, ',', '.') }}</p>
                                <p class="text-xs mt-1 {{ $stok > 0 ? 'text-gray-500' : 'text-red-600 font-semibold' }}">
                                    {{ $stok > 0 ? "Stok tersedia: {$stok}" : 'Stok habis' }}
                                </p>
                            </div>

                            <!-- Kontrol Kuantitas & Hapus -->
                            <div class="flex flex-col items-center sm:items-end gap-2">
                                
                                <!-- Satu Form Tunggal untuk Increment, Decrement, dan Input Manual -->
                                <form id="cart-form-{{ $item->cart_item_id }}"
                                    action="{{ route('cart.update', $item->cart_item_id) }}"
                                    method="POST"
                                    class="flex items-center bg-gray-50 border border-gray-200 rounded-lg overflow-hidden">
                                    @csrf
                                    @method('PATCH')

                                    <!-- Tombol Decrement -->
                                    <button type="button"
                                            data-btn="decrement"
                                            onclick="changeQty({{ $item->cart_item_id }}, -1)"
                                            {{ ($qty <= 1 || $stok < 1) ? 'disabled' : '' }}
                                            class="px-3 py-1.5 text-gray-600 hover:bg-gray-200 hover:text-black font-bold transition disabled:opacity-40 disabled:cursor-not-allowed disabled:hover:bg-transparent">
                                        -
                                    </button>

                                    <!-- Input Kuantitas Manual dengan Batas Stok -->
                                    <input type="number"
                                        name="jumlah"
                                        value="{{ $stok > 0 ? $qty : 0 }}"
                                        min="1"
                                        max="{{ max($stok, 1) }}"
                                        data-stock="{{ $stok }}"
                                        data-initial="{{ $qty }}"
                                        oninput="handleQtyInput(this)"
                                        onchange="commitQtyInput(this)"
                                        onkeydown="if(event.key === 'Enter'){ event.preventDefault(); this.blur(); }"
                                        {{ $stok < 1 ? 'disabled' : '' }}
                                        class="no-spinner w-14 py-1.5 text-center font-semibold text-sm bg-white border-x border-gray-200 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary disabled:bg-gray-100 disabled:text-gray-400">

                                    <!-- Tombol Increment -->
                                    <button type="button"
                                            data-btn="increment"
                                            onclick="changeQty({{ $item->cart_item_id }}, 1)"
                                            {{ ($qty >= $stok || $stok < 1) ? 'disabled' : '' }}
                                            class="px-3 py-1.5 text-gray-600 hover:bg-gray-200 hover:text-black font-bold transition disabled:opacity-40 disabled:cursor-not-allowed disabled:hover:bg-transparent">
                                        +
                                    </button>
                                </form>

                                <!-- Peringatan Otomatis Saat Input Melebihi Stok -->
                                <span data-clip-notice class="hidden text-[11px] text-amber-600 font-medium">
                                    Disesuaikan ke batas maksimal stok ({{ $stok }})
                                </span>

                                <!-- Total Harga per Item & Tombol Hapus -->
                                <div class="flex items-center gap-4 mt-1">
                                    <span class="text-sm font-bold text-gray-800">
                                        Rp {{ number_format($item->product->harga * $item->jumlah, 0, ',', '.') }}
                                    </span>
                                    
                                    <form action="{{ route('cart.destroy', $item->cart_item_id) }}" method="POST" onsubmit="return confirm('Hapus produk ini dari keranjang?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 transition" title="Hapus">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- SISI KANAN: Ringkasan Pembayaran -->
                <div class="lg:w-1/3">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 sticky top-24">
                        <h2 class="text-lg font-bold text-gray-900 mb-4">Ringkasan Belanja</h2>
                        
                        <form action="{{ route('checkout.process') }}" method="POST" target="_blank" id="checkoutForm">
                        <!-- <form action="{{ route('checkout.process') }}" method="POST"  id="checkoutForm"> -->
                            @csrf
                            
                            <div class="mb-4 text-sm text-gray-600 bg-gray-50 p-3 rounded-lg border border-gray-200">
                                <p class="font-bold text-gray-800 mb-1">Dikirim ke:</p>
                                <p>{{ $pengguna->alamat }}</p>
                            </div>

                            <!-- TAHAP 1: Pilih Kurir -->
                            <div class="mb-4">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Kurir</label>
                                <select id="courierSelect" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-primary">
                                    <option value="" disabled selected>-- Pilih Kurir --</option>
                                    <option value="jne">JNE</option>
                                    <option value="pos">POS Indonesia</option>
                                    <option value="sicepat">SiCepat</option>
                                </select>
                            </div>

                            <!-- TAHAP 2: Pilih Layanan (Muncul otomatis dari API) -->
                            <div class="mb-4 hidden" id="serviceWrapper">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Layanan Tersedia</label>
                                <select id="serviceSelect" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-primary">
                                    <option value="" disabled selected>-- Pilih Layanan --</option>
                                </select>
                            </div>
                            
                            <!-- Hidden input untuk disubmit -->
                            <input type="hidden" name="layanan_ongkir" id="hiddenLayananOngkir">

                            <div class="flex justify-between items-center mb-4 text-sm text-gray-600">
                                <span>Subtotal Barang</span>
                                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between items-center mb-4 text-sm text-gray-600">
                                <span>Ongkos Kirim</span>
                                <span id="displayOngkir" class="font-semibold text-gray-900">Rp 0</span>
                            </div>

                            <div class="border-t border-gray-100 my-4"></div>
                            
                            <div class="flex justify-between items-center mb-8">
                                <span class="text-base font-bold text-gray-900">Total Tagihan</span>
                                <span class="text-xl font-bold text-primary" id="displayTotal">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            <div>
                                <span class="text-xs text-gray-500">*Pembayaran dilakukan melalui bank transfer ke bank {{env('PAYMENT_BANK')}}</span>
                            </div>
                            <button type="submit" id="btnCheckout" class="w-full block text-center bg-primary hover:bg-indigo-700 text-white font-semibold py-3 rounded-xl transition duration-300 shadow-md opacity-50 cursor-not-allowed" disabled>
                                Lengkapi Pengiriman
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @else
            <!-- Jika Keranjang Kosong -->
            <div class="text-center py-20 bg-white rounded-2xl border border-gray-100 shadow-sm">
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-gray-50 mb-4">
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <h2 class="text-xl font-bold text-gray-900 mb-2">Keranjang Anda Kosong</h2>
                <p class="text-gray-500 mb-6">Sepertinya Anda belum menambahkan produk apapun.</p>
                <a href="{{ route('home') }}" class="inline-block bg-primary hover:bg-indigo-700 text-white font-semibold px-8 py-3 rounded-lg transition duration-300">
                    Mulai Belanja
                </a>
            </div>
        @endif
    </main>
    <script>
    const courierSelect = document.getElementById('courierSelect');
    const serviceWrapper = document.getElementById('serviceWrapper');
    const serviceSelect = document.getElementById('serviceSelect');
    const btnCheckout = document.getElementById('btnCheckout');
    
    const hiddenLayananOngkir = document.getElementById('hiddenLayananOngkir');
    const displayOngkir = document.getElementById('displayOngkir');
    const displayTotal = document.getElementById('displayTotal');
    const subtotalBarang = {{ $total }};

    // 1. Saat Kurir Dipilih (Tarik Data dari API)
    courierSelect.addEventListener('change', function() {
        let courier = this.value;
        
        // Reset tampilan saat kurir diganti
        displayOngkir.innerText = "Mencari layanan...";
        displayTotal.innerText = 'Rp ' + subtotalBarang.toLocaleString('id-ID');
        serviceWrapper.classList.add('hidden');
        serviceSelect.innerHTML = '<option value="" disabled selected>-- Pilih Layanan --</option>';
        
        btnCheckout.disabled = true;
        btnCheckout.classList.add('opacity-50', 'cursor-not-allowed');
        btnCheckout.innerText = "Lengkapi Pengiriman";

        fetch(`{{ route('api.calculate_cost') }}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ courier: courier })
        })
        .then(res => res.json())
        .then(data => {
            if(data.error) {
                alert(data.error);
                displayOngkir.innerText = "Gagal";
                return;
            }

            if(data.data && data.data.length > 0) {
                displayOngkir.innerText = "Pilih Layanan di Atas";
                
                // Masukkan data layanan ke dalam Dropdown ke-2
                data.data.forEach(item => {
                    let option = document.createElement('option');
                    // Format value yang disubmit: "NAMA_LAYANAN|HARGA" (contoh: "REG|45000")
                    option.value = `${item.service}|${item.cost}`;
                    // Tampilan tulisan di dropdown
                    option.text = `${item.service} - Rp ${item.cost.toLocaleString('id-ID')} (Est. ${item.etd})`;
                    serviceSelect.appendChild(option);
                });

                // Tampilkan form layanan
                serviceWrapper.classList.remove('hidden');
            } else {
                displayOngkir.innerText = "Kurir tidak tersedia";
            }
        })
        .catch(err => {
            console.error('Error:', err);
            displayOngkir.innerText = "Terjadi Kesalahan";
        });
    });

    // 2. Saat Layanan Dipilih (Hitung Total & Buka Tombol Bayar)
    serviceSelect.addEventListener('change', function() {
        let selectedValue = this.value; // Contoh isi: "REG|45000"
        if(!selectedValue) return;

        let arrData = selectedValue.split('|');
        let ongkir = parseInt(arrData[1]);
        
        // Simpan ke hidden input untuk backend OrderController
        hiddenLayananOngkir.value = selectedValue;

        // Ubah tampilan angka
        let totalAkhir = subtotalBarang + ongkir;
        displayOngkir.innerText = 'Rp ' + ongkir.toLocaleString('id-ID');
        displayTotal.innerText = 'Rp ' + totalAkhir.toLocaleString('id-ID');

        // Aktifkan Tombol
        btnCheckout.disabled = false;
        btnCheckout.classList.remove('opacity-50', 'cursor-not-allowed');
        btnCheckout.innerText = "Bayar Sekarang";
    });

    const qtyDebounceTimers = {};

    function updateStepButtons(form, currentQty, maxStock) {
        const btnDec = form.querySelector('[data-btn="decrement"]');
        const btnInc = form.querySelector('[data-btn="increment"]');

        if (btnDec) btnDec.disabled = currentQty <= 1 || maxStock < 1;
        if (btnInc) btnInc.disabled = currentQty >= maxStock || maxStock < 1;
    }

    function showClipNotice(form) {
        const notice = form.parentElement.querySelector('[data-clip-notice]');
        if (!notice) return;
        notice.classList.remove('hidden');
        clearTimeout(notice._hideTimer);
        notice._hideTimer = setTimeout(() => notice.classList.add('hidden'), 2500);
    }

    // Optimasi tombol + dan - dengan debounce (klik cepat hanya mengirim 1 request akhir)
    function changeQty(cartItemId, delta) {
        const form = document.getElementById('cart-form-' + cartItemId);
        if (!form) return;

        const input = form.querySelector('input[name="jumlah"]');
        const maxStock = parseInt(input.dataset.stock, 10) || 0;
        if (maxStock < 1) return;

        const current = parseInt(input.value, 10) || 1;
        const next = Math.min(Math.max(current + delta, 1), maxStock);

        if (next === current) {
            updateStepButtons(form, current, maxStock);
            return;
        }

        input.value = next;
        updateStepButtons(form, next, maxStock);

        // Tunda submit 450ms agar klik beruntun digabung menjadi 1 pembaruan
        clearTimeout(qtyDebounceTimers[cartItemId]);
        qtyDebounceTimers[cartItemId] = setTimeout(() => {
            submitCartForm(form, input);
        }, 450);
    }

    // Clipping otomatis secara real-time saat user mengetik angka
    function handleQtyInput(input) {
        const form = input.closest('form');
        const maxStock = parseInt(input.dataset.stock, 10) || 0;

        // Bersihkan karakter non-angka
        input.value = input.value.replace(/[^0-9]/g, '');

        // Biarkan kosong sementara saat user menghapus angka dengan backspace
        if (input.value === '') {
            updateStepButtons(form, 1, maxStock);
            return;
        }

        let val = parseInt(input.value, 10);

        if (val > maxStock) {
            val = maxStock;
            input.value = maxStock;
            showClipNotice(form);
        } else if (val < 1) {
            val = 1;
            input.value = 1;
        }

        updateStepButtons(form, val, maxStock);
    }

    // Validasi final & simpan saat selesai mengetik (blur / Enter)
    function commitQtyInput(input) {
        const form = input.closest('form');
        const maxStock = parseInt(input.dataset.stock, 10) || 0;
        if (maxStock < 1) return;

        let val = parseInt(input.value, 10);
        if (isNaN(val) || val < 1) {
            val = 1;
        } else if (val > maxStock) {
            val = maxStock;
            showClipNotice(form);
        }

        input.value = val;
        updateStepButtons(form, val, maxStock);
        submitCartForm(form, input);
    }

    function submitCartForm(form, input) {
        const initial = parseInt(input.dataset.initial, 10);
        const current = parseInt(input.value, 10);

        // Jangan kirim request jika nilai akhir sama dengan nilai awal
        if (current === initial || form.dataset.submitting === 'true') return;

        form.dataset.submitting = 'true';
        form.classList.add('opacity-60', 'pointer-events-none');
        form.submit();
    }
// REFRESHER
    document.getElementById('checkoutForm').addEventListener('submit', function () {
        const submitBtn = this.querySelector('button[type="submit"], input[type="submit"]');

        // Nonaktifkan tombol sesaat setelah form dikirim untuk mencegah klik ganda
        setTimeout(function () {
            if (submitBtn) {
                submitBtn.disabled = true;
            }
        }, 0);

        // Refresh tab sebelumnya setelah request POST terkirim ke tab baru dan diproses server
        setTimeout(function () {
            window.location.reload();
        }, 1500);
    });
    </script>
</body>
</html>