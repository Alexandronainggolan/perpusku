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

        $books = Book::factory(20)->create();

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