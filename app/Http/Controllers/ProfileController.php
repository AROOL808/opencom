<?php

namespace App\Http\Controllers;

use App\Models\Konfigurasi;
use App\Models\Pengguna;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit(Request $request): View|RedirectResponse
    {
        $pengguna = Pengguna::where('username', session('username'))->firstOrFail();

       if (!session('user_logged_in') && session('username')) {
            return redirect()->route('login')->with('error', 'Silakan masuk untuk mengedit profil Anda.');
        }

        return view('profile', [
            'pengguna' => $pengguna,
            'store' => Konfigurasi::first(),
            'address' => $this->addressFields($pengguna->alamat ?? ''),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $pengguna = Pengguna::where('username', session('username'))->firstOrFail();

       if (!session('user_logged_in') && session('username')) {
            return redirect()->route('login')->with('error', 'Silakan masuk untuk mengedit profil Anda.');
        }

        $validated = $request->validate([
            'nama_user' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('pengguna', 'username')->ignore($pengguna->getKey(), 'user_id')],
            'no_telepon' => ['required', 'string', 'max:20', 'regex:/\A\+?[0-9][0-9 ()-]{5,19}\z/'],
            'nama_jalan' => ['required', 'string', 'max:255'],
            'rt' => ['nullable', 'string', 'regex:/\A[0-9]{1,3}\z/'],
            'rw' => ['nullable', 'string', 'regex:/\A[0-9]{1,3}\z/'],
            'kelurahan' => ['required', 'string', 'max:100'],
            'kecamatan' => ['required', 'string', 'max:100'],
            'kota' => ['required', 'string', 'max:100'],
            'provinsi' => ['required', 'string', 'max:100'],
            'kode_pos' => ['required', 'string', 'regex:/\A[0-9]{5}\z/'],
        ], [
            'rt.regex' => 'RT harus terdiri dari 1 sampai 3 angka.',
            'rw.regex' => 'RW harus terdiri dari 1 sampai 3 angka.',
            'kode_pos.regex' => 'Kode pos harus terdiri dari 5 angka.',
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'max' => ':attribute maksimal :max karakter.',
            'username.unique' => 'Username ini sudah digunakan, silakan pilih yang lain.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, strip (-), dan garis bawah (_).',
            'no_telepon.regex' => 'Masukkan nomor telepon yang valid, misalnya 081234567890 atau +6281234567890.',
        ], [
            'nama_user' => 'Nama lengkap',
            'username' => 'Username',
            'no_telepon' => 'Nomor telepon',
            'nama_jalan' => 'Nama jalan dan nomor rumah',
            'rt' => 'RT', 'rw' => 'RW', 'kelurahan' => 'Kelurahan/desa',
            'kecamatan' => 'Kecamatan', 'kota' => 'Kota/kabupaten',
            'provinsi' => 'Provinsi', 'kode_pos' => 'Kode pos',
        ]);

        $addressParts = [trim($validated['nama_jalan'])];
        if (isset($validated['rt']) && $validated['rt'] !== '') {
            $addressParts[] = 'RT '.$validated['rt'];
        }
        if (isset($validated['rw']) && $validated['rw'] !== '') {
            $addressParts[] = 'RW '.$validated['rw'];
        }
        $addressParts[] = 'Kel./Desa '.trim($validated['kelurahan']);
        $addressParts[] = 'Kec. '.trim($validated['kecamatan']);
        $addressParts[] = trim($validated['kota']);
        $addressParts[] = trim($validated['provinsi']);
        $addressParts[] = $validated['kode_pos'];

        $pengguna->update([
            'nama_user' => $validated['nama_user'],
            'username' => $validated['username'],
            'no_telepon' => $validated['no_telepon'],
            'alamat' => implode(', ', $addressParts),
        ]);
        $request->session()->put('username', $pengguna->username);

        return redirect()->route('profile.edit')->with('success', 'Profil dan alamat pengiriman berhasil diperbarui.');
    }

    private function addressFields(string $alamat): array
    {
        $fields = array_fill_keys(['nama_jalan', 'rt', 'rw', 'kelurahan', 'kecamatan', 'kota', 'provinsi', 'kode_pos'], '');
        $fields['nama_jalan'] = $alamat;
        $fields['legacy'] = $alamat !== '';
        $pattern = '~\\A(?<nama_jalan>.+?)(?:, RT (?<rt>[0-9]{1,3}))?(?:, RW (?<rw>[0-9]{1,3}))?, Kel\\./Desa (?<kelurahan>[^,]+), Kec\\. (?<kecamatan>[^,]+), (?<kota>[^,]+), (?<provinsi>[^,]+), (?<kode_pos>[0-9]{5})\\z~us';
        if (preg_match($pattern, $alamat, $matches)) {
            foreach (array_keys($fields) as $field) {
                if (isset($matches[$field])) {
                    $fields[$field] = $matches[$field];
                }
            }
            $fields['legacy'] = false;
        }

        return $fields;
    }
}
