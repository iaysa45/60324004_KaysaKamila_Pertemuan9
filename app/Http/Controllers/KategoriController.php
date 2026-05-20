<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KategoriController extends Controller
{
    /**
     * Data master kategori (simulasi database).
     * Dalam project nyata, data ini diambil dari Model / Database.
     */
    private function getKategoriData(): array
    {
        return [
            [
                'id'          => 1,
                'nama'        => 'Programming',
                'deskripsi'   => 'Buku pemrograman dan coding untuk berbagai bahasa dan framework',
                'jumlah_buku' => 25,
            ],
            [
                'id'          => 2,
                'nama'        => 'Kesehatan',
                'deskripsi'   => 'Buku tentang kesehatan, medis, dan gaya hidup sehat',
                'jumlah_buku' => 18,
            ],
            [
                'id'          => 3,
                'nama'        => 'Sains & Teknologi',
                'deskripsi'   => 'Buku ilmu pengetahuan alam, fisika, kimia, dan teknologi modern',
                'jumlah_buku' => 30,
            ],
            [
                'id'          => 4,
                'nama'        => 'Bisnis & Ekonomi',
                'deskripsi'   => 'Buku manajemen bisnis, kewirausahaan, investasi, dan ekonomi',
                'jumlah_buku' => 22,
            ],
            [
                'id'          => 5,
                'nama'        => 'Seni & Desain',
                'deskripsi'   => 'Buku desain grafis, fotografi, arsitektur, dan seni rupa',
                'jumlah_buku' => 14,
            ],
        ];
    }

    /**
     * Data buku per kategori (simulasi relasi).
     */
    private function getBukuByKategori(int $kategoriId): array
    {
        $data = [
            1 => [ // Programming
                ['judul' => 'Clean Code',                  'penulis' => 'Robert C. Martin',   'tahun' => 2008, 'stok' => 5],
                ['judul' => 'The Pragmatic Programmer',    'penulis' => 'David Thomas',        'tahun' => 2019, 'stok' => 3],
                ['judul' => 'Laravel: Up & Running',       'penulis' => 'Matt Stauffer',       'tahun' => 2022, 'stok' => 8],
                ['judul' => 'JavaScript: The Good Parts',  'penulis' => 'Douglas Crockford',   'tahun' => 2008, 'stok' => 2],
                ['judul' => 'Python Crash Course',         'penulis' => 'Eric Matthes',        'tahun' => 2023, 'stok' => 10],
            ],
            2 => [ // Kesehatan
                ['judul' => 'Hidup Sehat di Era Digital',  'penulis' => 'dr. Ahmad Rifai',     'tahun' => 2021, 'stok' => 4],
                ['judul' => 'Nutrisi untuk Otak',          'penulis' => 'Lisa Feldman',        'tahun' => 2020, 'stok' => 6],
                ['judul' => 'Panduan Yoga Pemula',         'penulis' => 'Anita Rahardjo',      'tahun' => 2022, 'stok' => 0],
                ['judul' => 'Kesehatan Mental Remaja',     'penulis' => 'Retno Wulandari',     'tahun' => 2023, 'stok' => 7],
            ],
            3 => [ // Sains & Teknologi
                ['judul' => 'A Brief History of Time',     'penulis' => 'Stephen Hawking',     'tahun' => 1988, 'stok' => 5],
                ['judul' => 'The Code Book',               'penulis' => 'Simon Singh',         'tahun' => 1999, 'stok' => 3],
                ['judul' => 'AI Superpowers',              'penulis' => 'Kai-Fu Lee',          'tahun' => 2018, 'stok' => 9],
                ['judul' => 'Sapiens',                     'penulis' => 'Yuval Noah Harari',   'tahun' => 2011, 'stok' => 12],
            ],
            4 => [ // Bisnis & Ekonomi
                ['judul' => 'Rich Dad Poor Dad',           'penulis' => 'Robert Kiyosaki',     'tahun' => 1997, 'stok' => 6],
                ['judul' => 'Zero to One',                 'penulis' => 'Peter Thiel',         'tahun' => 2014, 'stok' => 4],
                ['judul' => 'The Lean Startup',            'penulis' => 'Eric Ries',           'tahun' => 2011, 'stok' => 2],
                ['judul' => 'Thinking, Fast and Slow',     'penulis' => 'Daniel Kahneman',     'tahun' => 2011, 'stok' => 5],
                ['judul' => 'Atomic Habits',               'penulis' => 'James Clear',         'tahun' => 2018, 'stok' => 15],
            ],
            5 => [ // Seni & Desain
                ['judul' => 'The Design of Everyday Things', 'penulis' => 'Don Norman',        'tahun' => 2013, 'stok' => 3],
                ['judul' => 'Steal Like an Artist',          'penulis' => 'Austin Kleon',      'tahun' => 2012, 'stok' => 7],
                ['judul' => 'Grid Systems in Design',        'penulis' => 'Josef Müller',      'tahun' => 1981, 'stok' => 1],
            ],
        ];

        return $data[$kategoriId] ?? [];
    }

    // ════════════════════════════════════════════════
    //  index() — Tampilkan semua kategori
    // ════════════════════════════════════════════════
    public function index()
    {
        $kategori_list = $this->getKategoriData();

        return view('kategori.index', compact('kategori_list'));
    }

    // ════════════════════════════════════════════════
    //  show($id) — Detail satu kategori + daftar buku
    // ════════════════════════════════════════════════
    public function show($id)
    {
        $semua = $this->getKategoriData();

        // Cari kategori berdasarkan ID
        $kategori = collect($semua)->firstWhere('id', (int) $id);

        // Jika tidak ditemukan, redirect ke index dengan pesan error
        if (! $kategori) {
            return redirect()->route('kategori.index')
                             ->with('error', "Kategori dengan ID {$id} tidak ditemukan.");
        }

        $buku_list = $this->getBukuByKategori((int) $id);

        return view('kategori.show', compact('kategori', 'buku_list'));
    }

    // ════════════════════════════════════════════════
    //  search($keyword) — Filter kategori by keyword
    // ════════════════════════════════════════════════
    public function search($keyword)
    {
        $semua   = $this->getKategoriData();
        $keyword = trim($keyword);

        // Filter: cocokkan nama atau deskripsi (case-insensitive)
        $hasil = array_values(array_filter($semua, function ($k) use ($keyword) {
            return str_contains(strtolower($k['nama']),      strtolower($keyword))
                || str_contains(strtolower($k['deskripsi']), strtolower($keyword));
        }));

        return view('kategori.search', compact('hasil', 'keyword'));
    }
}
