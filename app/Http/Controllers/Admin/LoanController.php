<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with(['user', 'book'])
            ->orderByRaw('returned_at IS NOT NULL') // yang belum kembali tampil di atas
            ->latest('borrowed_at')
            ->paginate(10);

        return view('admin.loans.index', compact('loans'));
    }

    public function return(Loan $loan)
    {
        if ($loan->isReturned()) {
            return back()->with('error', 'Buku ini sudah dikembalikan.');
        }

        DB::transaction(function () use ($loan) {
            $loan->update(['returned_at' => now()->toDateString()]);
            $loan->book->increment('stock');
        });

        return back()->with('success', 'Buku ditandai sudah dikembalikan.');
    }
}