<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    private function rules(): array
    {
        return [
            'title' => 'required|string|max:150',
            'author' => 'required|string|max:100',
            'year' => 'nullable|integer|min:1000|max:' . date('Y'),
            'status' => 'required|in:ingin_dibaca,sedang_dibaca,selesai',
            'notes' => 'nullable|string|max:1000',
        ];
    }

    private function own(Book $book): Book
    {
        abort_if($book->user_id !== auth()->id(), 403);
        return $book;
    }

    public function index(Request $request)
    {
        $books = auth()->user()->books()
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) =>
                $w->where('title', 'like', "%$s%")->orWhere('author', 'like', "%$s%")))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('books.index', compact('books'));
    }

    public function create()
    {
        return view('books.form', ['book' => new Book()]);
    }

    public function store(Request $request)
    {
        auth()->user()->books()->create($request->validate($this->rules()));
        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Book $book)
    {
        return view('books.form', ['book' => $this->own($book)]);
    }

    public function update(Request $request, Book $book)
    {
        $this->own($book)->update($request->validate($this->rules()));
        return redirect()->route('books.index')->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Book $book)
    {
        $this->own($book)->delete();
        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus.');
    }
}