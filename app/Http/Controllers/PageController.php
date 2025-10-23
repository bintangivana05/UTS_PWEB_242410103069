<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function processLogin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $username = $request->username;

        return redirect()->route('dashboard', ['username' => $username]);
    }

    public function dashboard(Request $request)
    {
        $username = $request->query('username', 'Guest');

        return view('dashboard', [
            'username' => $username
        ]);
    }

    public function profile(Request $request)
    {
        $username = $request->query('username', 'Guest');

        return view('profile', [
            'username' => $username
        ]);
    }

    public function pengelolaan(Request $request)
    {
        $username = $request->query('username', 'Guest');

        $jenisSampah = [
            [
                'id' => 1,
                'nama' => 'Plastik PET',
                'kategori' => 'Anorganik',
                'harga' => 3000,
                'deskripsi' => 'Botol plastik minuman'
            ],
            [
                'id' => 2,
                'nama' => 'Kardus',
                'kategori' => 'Anorganik',
                'harga' => 1500,
                'deskripsi' => 'Kardus bekas kemasan'
            ],
            [
                'id' => 3,
                'nama' => 'Sisa Makanan',
                'kategori' => 'Organik',
                'harga' => 0,
                'deskripsi' => 'Sampah organik dari dapur'
            ],
            [
                'id' => 4,
                'nama' => 'Kaleng Aluminium',
                'kategori' => 'Anorganik',
                'harga' => 5000,
                'deskripsi' => 'Kaleng minuman bekas'
            ],
            [
                'id' => 5,
                'nama' => 'Baterai',
                'kategori' => 'B3',
                'harga' => 0,
                'deskripsi' => 'Baterai bekas berbahaya'
            ]
        ];

        $petugas = [
            [
                'id' => 1,
                'nama' => 'Nafisa',
                'wilayah' => 'Zona A - Perumahan',
                'jadwal' => 'Senin, Rabu, Jumat',
                'no_hp' => '081234567890'
            ],
            [
                'id' => 2,
                'nama' => 'Tatang',
                'wilayah' => 'Zona B - Pasar',
                'jadwal' => 'Selasa, Kamis, Sabtu',
                'no_hp' => '082322999888'
            ],
            [
                'id' => 3,
                'nama' => 'Wulan Dwi',
                'wilayah' => 'Zona C - Perumahan',
                'jadwal' => 'Senin - Sabtu',
                'no_hp' => '081217128344'
            ]
        ];

        $pengangkutan = [
            [
                'id' => 1,
                'tanggal' => '2025-10-20',
                'petugas' => 'Nafisa',
                'jenis_sampah' => 'Plastik PET',
                'berat' => 25.5,
                'lokasi' => 'Jl. Kalimantan 2',
                'status' => 'Selesai'
            ],
            [
                'id' => 2,
                'tanggal' => '2025-10-21',
                'petugas' => 'Tatang',
                'jenis_sampah' => 'Sisa Makanan',
                'berat' => 150.0,
                'lokasi' => 'Pasar Banyuwangi',
                'status' => 'Selesai'
            ],
            [
                'id' => 3,
                'tanggal' => '2025-10-22',
                'petugas' => 'Wulan Dwi',
                'jenis_sampah' => 'Kardus',
                'berat' => 45.0,
                'lokasi' => 'Jalan Halmahera',
                'status' => 'Proses'
            ]
        ];

        return view('pengelolaan', [
            'username' => $username,
            'jenisSampah' => $jenisSampah,
            'petugas' => $petugas,
            'pengangkutan' => $pengangkutan
        ]);
    }

    public function logout()
    {
        return redirect()->route('login');
    }
}
