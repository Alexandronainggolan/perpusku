<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin Perpustakaan',
            'email' => 'admin@perpus.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $members = collect([
            ['Budi Santoso', 'budi@perpus.test'],
            ['Siti Aminah', 'siti@perpus.test'],
        ])->map(fn ($m) => User::factory()->create([
            'name' => $m[0],
            'email' => $m[1],
            'password' => 'password',
        ]));

        $data = [
            ['Laskar Pelangi', 'Andrea Hirata', 'Fiksi', 2005, 'Kisah sepuluh anak dari keluarga sederhana di Belitung yang bersekolah di sebuah sekolah dasar yang hampir ditutup. Dengan bimbingan guru-guru yang gigih, mereka belajar tentang persahabatan, mimpi, dan semangat menuntut ilmu.'],
            ['Sang Pemimpi', 'Andrea Hirata', 'Fiksi', 2006, 'Lanjutan Laskar Pelangi. Ikal dan Arai, dua sahabat dari Belitung, berjuang melewati masa SMA sambil menjaga mimpi untuk melanjutkan kuliah hingga ke luar negeri.'],
            ['Bumi Manusia', 'Pramoedya Ananta Toer', 'Fiksi', 1980, 'Minke, seorang pribumi terpelajar pada masa kolonial Hindia Belanda, jatuh cinta kepada Annelies dan menghadapi ketidakadilan hukum kolonial. Buku pertama dari Tetralogi Buru.'],
            ['Negeri 5 Menara', 'A. Fuadi', 'Fiksi', 2009, 'Alif, anak dari Maninjau, menuntut ilmu di sebuah pondok pesantren di Jawa Timur. Bersama kelima sahabatnya, ia belajar bahwa kesungguhan akan membawa hasil.'],
            ['Cantik Itu Luka', 'Eka Kurniawan', 'Fiksi', 2002, 'Novel yang mengikuti Dewi Ayu dan keturunannya dengan latar sejarah Indonesia sejak masa kolonial, memadukan kisah keluarga, sejarah, dan unsur mitos.'],
            ['Laut Bercerita', 'Leila S. Chudori', 'Fiksi', 2017, 'Kisah para aktivis mahasiswa yang hilang pada akhir masa Orde Baru, diceritakan dari sudut pandang korban dan keluarga yang menunggu mereka pulang.'],
            ['Pulang', 'Leila S. Chudori', 'Fiksi', 2012, 'Dimas Suryo, seorang eksil politik di Paris setelah peristiwa 1965, bergulat dengan rindu pada tanah air dan keluarga yang ia tinggalkan.'],
            ['Ayat-Ayat Cinta', 'Habiburrahman El Shirazy', 'Fiksi', 2004, 'Fahri, mahasiswa Indonesia di Kairo, menjalani hari-hari studi sekaligus menghadapi persoalan cinta dan keimanan.'],
            ['Dilan 1990', 'Pidi Baiq', 'Fiksi', 2014, 'Kisah Milea dan Dilan, dua siswa SMA di Bandung pada tahun 1990, dengan gaya penceritaan yang ringan dan jenaka.'],
            ['Perahu Kertas', 'Dee Lestari', 'Fiksi', 2009, 'Kugy yang gemar menulis dongeng dan Keenan yang berbakat melukis mencari jalan menuju mimpi masing-masing, sambil dipertemukan oleh cinta.'],
            ['Ronggeng Dukuh Paruk', 'Ahmad Tohari', 'Fiksi', 1982, 'Srintil, penari ronggeng di Dukuh Paruk, dan Rasus, pemuda yang mencintainya, hidup di tengah tradisi desa dan gejolak politik pada pertengahan 1960-an.'],
            ['Bumi', 'Tere Liye', 'Fiksi', 2014, 'Raib, gadis biasa yang punya kemampuan menghilang, bersama kedua temannya menemukan dunia paralel dan memulai petualangan yang tak terduga.'],
            ['Hujan', 'Tere Liye', 'Fiksi', 2016, 'Berlatar masa depan setelah bencana besar, novel ini mengikuti Lail dan Esok dalam cerita tentang kehilangan, ingatan, dan harapan.'],
            ['Habis Gelap Terbitlah Terang', 'R.A. Kartini', 'Sejarah', 1911, 'Kumpulan surat R.A. Kartini kepada sahabat-sahabatnya yang memuat gagasan tentang pendidikan dan kedudukan perempuan pada zamannya.'],
            ['Madilog', 'Tan Malaka', 'Sejarah', 1943, 'Karya Tan Malaka tentang materialisme, dialektika, dan logika sebagai cara berpikir untuk memajukan bangsa.'],
            ['Sejarah Indonesia Modern 1200-2008', 'M.C. Ricklefs', 'Sejarah', 2008, 'Buku rujukan yang menelusuri perjalanan sejarah Indonesia dari masuknya Islam hingga masa reformasi.'],
            ['Filosofi Teras', 'Henry Manampiring', 'Pengembangan Diri', 2018, 'Pengantar filsafat Stoisisme yang dikaitkan dengan persoalan hidup sehari-hari, seperti mengelola emosi dan fokus pada hal yang bisa dikendalikan.'],
            ['Atomic Habits', 'James Clear', 'Pengembangan Diri', 2018, 'Panduan membangun kebiasaan baik dan meninggalkan kebiasaan buruk melalui perubahan kecil yang dilakukan secara konsisten.'],
            ['Sapiens: Riwayat Singkat Umat Manusia', 'Yuval Noah Harari', 'Sains', 2011, 'Tinjauan sejarah umat manusia dari zaman purba hingga modern, dan bagaimana kemampuan berimajinasi bersama membentuk peradaban.'],
            ['Rich Dad Poor Dad', 'Robert T. Kiyosaki', 'Bisnis', 1997, 'Buku tentang literasi keuangan yang membandingkan cara pandang dua figur ayah terhadap uang, aset, dan investasi.'],
        ];

        $books = collect($data)->map(fn ($b) => Book::create([
            'title' => $b[0],
            'author' => $b[1],
            'category' => $b[2],
            'year' => $b[3],
            'description' => $b[4],
            'stock' => rand(2, 5),
        ]));

        // Dua pinjaman contoh untuk Budi (stok ikut berkurang)
        foreach ($books->take(2) as $book) {
            Loan::create([
                'user_id' => $members[0]->id,
                'book_id' => $book->id,
                'borrowed_at' => now()->toDateString(),
                'due_at' => now()->addDays(7)->toDateString(),
            ]);
            $book->decrement('stock');
        }
    }
}