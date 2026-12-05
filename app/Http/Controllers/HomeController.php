<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Pengguna;
use App\Models\Keranjang;
use App\Models\ItemKeranjang;
use Illuminate\Http\Request;
use App\Models\Hero;

class HomeController extends Controller
{
    public function index()
    {
        $heroSlides = [
            [
                'title' => 'Diskon Musim Panas 50%',
                'desc' => 'Koleksi pakaian pria terbaik untuk musim ini. Jangan sampai kehabisan!',
                'image' => 'https://images.unsplash.com/photo-1483985988355-763728e1935b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'cta' => 'Belanja Sekarang'
            ],
            [
                'title' => 'Sneakers Rilis Terbaru',
                'desc' => 'Langkah lebih gaya dengan koleksi sneakers eksklusif minggu ini.',
                'image' => 'https://images.unsplash.com/photo-1549298916-b41d501d3772?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'cta' => 'Lihat Koleksi'
            ],
            [
                'title' => 'Aksesoris Premium',
                'desc' => 'Lengkapi gayamu dengan jam tangan minimalis dan elegan.',
                'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                'cta' => 'Eksplor Aksesoris'
            ]
        ];
        $categories = Kategori::aktif()->get();;
        
        // Mengambil 4 produk terbaru sebagai "Produk Terpopuler" simulasi
        $popularProducts = Produk::aktif() ->whereHas('category', function ($query) { $query->aktif(); }) ->latest() ->take(4) ->get();
        
        // Mengelompokkan produk berdasarkan kategori
        $productsByCategory = Kategori::aktif() ->with(['produk' => function ($query) { $query->aktif(); }]) ->get(); 

        // Menghitung jumlah isi keranjang user yang sedang login
        $cartCount = 0;
        if (session('user_logged_in')) {
            $pengguna = Pengguna::where('username', session('username'))->first();
            if ($pengguna) {
                $keranjang = Keranjang::where('user_id', $pengguna->user_id)->first();
                if ($keranjang) {
                    $cartCount = ItemKeranjang::where('cart_id', $keranjang->cart_id)->count();
                }
            }
        }

        $heroes = Hero::orderBy('urutan', 'asc')->get();

        $cartQuantities = [];

        if (session('user_logged_in') && session('username')) {
            $pengguna = Pengguna::where('username', session('username'))->first();
            if ($pengguna) {
                $keranjang = Keranjang::where('user_id', $pengguna->user_id)->first();
                if ($keranjang) {
                    $cartQuantities = ItemKeranjang::where('cart_id', $keranjang->cart_id)
                        ->pluck('jumlah', 'product_id')
                        ->toArray();
                }
            }
        }

        return view('welcome', compact('heroes', 'heroSlides','categories', 'popularProducts', 'productsByCategory', 'cartCount', 'cartQuantities'));
    }

    //  FUNGSI MENAMBAH KE KERANJANG
   public function addToCart(Request $request, $product_id)
    {
       if (!session('user_logged_in')) {
            return redirect()->route('login')->with('error', 'Silakan masuk terlebih dahulu untuk berbelanja.');
        }

        // Ambil produk aktif dan pastikan tersedia
        $produk = Produk::aktif()->findOrFail($product_id);

        if ($produk->stok < 1) {
            return back()->with('error', 'Maaf, stok produk sedang habis.');
        }

        // Validasi input jumlah maksimal sesuai stok produk
        $request->validate([
            'jumlah' => 'required|integer|min:1|max:' . $produk->stok,
        ]);

        $pengguna = Pengguna::where('username', session('username'))->firstOrFail();

        $keranjang = Keranjang::firstOrCreate([
            'user_id' => $pengguna->user_id
        ]);

        // Cek apakah produk ini sudah ada di keranjang milik user
        $item = ItemKeranjang::where('cart_id', $keranjang->cart_id)
                            ->where('product_id', $product_id)
                            ->first();

        if ($request->input('mode') === 'set') {
            // DARI MODAL: Langsung set total jumlah akhir sesuai input modal
            if ($item) {
                $item->jumlah = $request->jumlah;
                $item->save();
            } else {
                ItemKeranjang::create([
                    'cart_id'    => $keranjang->cart_id,
                    'product_id' => $product_id,
                    'jumlah'     => $request->jumlah,
                ]);
            }
        } else {
            // DARI DETAIL PRODUK: Tambahkan ke jumlah yang sudah ada & cek batas stok
            $existingQty = $item ? $item->jumlah : 0;
            $totalBaru = $existingQty + $request->jumlah;

            if ($totalBaru > $produk->stok) {
                return back()->with('error', 'Total jumlah di keranjang melebihi stok tersedia (' . $produk->stok . ' pcs).');
            }

            if ($item) {
                $item->jumlah = $totalBaru;
                $item->save();
            } else {
                ItemKeranjang::create([
                    'cart_id'    => $keranjang->cart_id,
                    'product_id' => $product_id,
                    'jumlah'     => $request->jumlah,
                ]);
            }
        }

        return back()->with('success', 'Keranjang belanja berhasil diperbarui!');
    }
    
    public function showProduct($product_id)
    {
       $product = Produk::aktif()
        ->with('category')
        ->where('product_id', $product_id)
        ->firstOrFail();

        $cartCount = 0;
        $inCartQty = 0;

        if (session('user_logged_in')) {
            $pengguna = Pengguna::where('username', session('username'))->first();
            if ($pengguna) {
                $keranjang = Keranjang::where('user_id', $pengguna->user_id)->first();
                if ($keranjang) {
                    $cartCount = ItemKeranjang::where('cart_id', $keranjang->cart_id)->count();
                    $inCartQty = (int) ItemKeranjang::where('cart_id', $keranjang->cart_id)
                        ->where('product_id', $product->product_id)
                        ->value('jumlah');
                }
            }
        }

        // Nilai default input: jumlah di keranjang jika sudah ada, atau 1 jika belum
        if ($product->stok < 1) {
            $initialQty = 0;
        } else {
            $initialQty = $inCartQty > 0 ? min($inCartQty, $product->stok) : 1;
        }

        return view('product-detail', compact('product', 'cartCount', 'inCartQty', 'initialQty'));
    }
}
