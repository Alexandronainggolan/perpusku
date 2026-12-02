<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Support\Facades\DB;

class MemberLoanController extends Controller
{
    public const MAX_ACTIVE = 3;
    public const LOAN_DAYS = 7;

    public function index()
    {
        $loans = auth()->user()->loans()
            ->with('book')
            ->latest('borrowed_at')
            ->latest('id')
            ->paginate(10);

        $activeCount = auth()->user()->loans()->whereNull('returned_at')->count();

        return view('member.loans.index', [
            'loans' => $loans,
            'activeCount' => $activeCount,
            'maxActive' => self::MAX_ACTIVE,
        ]);
    }

    public function store(Book $book)
    {
        $user = auth()->user();
        abort_if($user->isAdmin(), 403, 'Admin tidak dapat meminjam buku.');

        $error = DB::transaction(function () use ($book, $user) {
            // kunci baris buku supaya stok tidak diambil dua orang sekaligus
            $book = Book::lockForUpdate()->findOrFail($book->id);

            if ($book->stock < 1) {
                return 'Stok buku habis.';
            }

            $active = $user->loans()->whereNull('returned_at');

            if ((clone $active)->where('book_id', $book->id)->exists()) {
                return 'Anda sedang meminjam buku ini.';
            }

            if ((clone $active)->count() >= self::MAX_ACTIVE) {
                return 'Batas pinjaman aktif ' . self::MAX_ACTIVE . ' buku sudah tercapai.';
            }

            Loan::create([
                'user_id' => $user->id,
                'book_id' => $book->id,
                'borrowed_at' => now()->toDateString(),
                'due_at' => now()->addDays(self::LOAN_DAYS)->toDateString(),
            ]);
            $book->decrement('stock');

            return null;
        });

        if ($error) {
            return back()->with('error', $error);
        }

        return redirect()->route('member.loans.index')
            ->with('success', 'Berhasil meminjam buku. Jatuh tempo ' . self::LOAN_DAYS . ' hari lagi.');
    }
}