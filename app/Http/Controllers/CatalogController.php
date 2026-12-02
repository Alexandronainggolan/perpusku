<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::query()
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) =>
                $w->where('title', 'like', "%$s%")->orWhere('author', 'like', "%$s%")))
            ->when($request->category, fn ($q, $c) => $q->where('category', $c))
            ->orderBy('title')
            ->paginate(9)
            ->withQueryString();

        $categories = Book::distinct()->orderBy('category')->pluck('category');

        // id buku yang sedang dipinjam user ini (untuk menonaktifkan tombol)
        $activeBookIds = auth()->user()->loans()
            ->whereNull('returned_at')
            ->pluck('book_id')
            ->all();

        return view('catalog.index', [
            'books' => $books,
            'categories' => $categories,
            'activeBookIds' => $activeBookIds,
            'maxActive' => MemberLoanController::MAX_ACTIVE,
        ]);
    }
}