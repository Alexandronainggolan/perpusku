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

    public function show(Book $book)
    {
        $active = auth()->user()->loans()->whereNull('returned_at');

        $related = Book::where('category', $book->category)
            ->whereKeyNot($book->id)
            ->inRandomOrder()
            ->limit(3)
            ->get();

        return view('catalog.show', [
            'book' => $book,
            'isBorrowed' => (clone $active)->where('book_id', $book->id)->exists(),
            'activeCount' => (clone $active)->count(),
            'maxActive' => MemberLoanController::MAX_ACTIVE,
            'loanDays' => MemberLoanController::LOAN_DAYS,
            'related' => $related,
        ]);
    }
}