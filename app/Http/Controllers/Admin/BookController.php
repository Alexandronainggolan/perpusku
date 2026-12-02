<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    private function rules(): array
    {
        return [
            'title' => 'required|string|max:150',
            'author' => 'required|string|max:100',
            'category' => 'required|string|max:50',
            'year' => 'nullable|integer|min:1000|max:' . date('Y'),
            'stock' => 'required|integer|min:0|max:999',
            'description' => 'nullable|string|max:2000',
            'cover' => 'nullable|image|max:2048',
            'remove_cover' => 'nullable|boolean',
        ];
    }

    public function index(Request $request)
    {
        $books = Book::query()
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) =>
                $w->where('title', 'like', "%$s%")->orWhere('author', 'like', "%$s%")))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        return view('admin.books.form', ['book' => new Book(['stock' => 1, 'category' => 'Umum'])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        unset($data['cover'], $data['remove_cover']);

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        Book::create($data);

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Book $book)
    {
        return view('admin.books.form', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $data = $request->validate($this->rules());
        unset($data['cover'], $data['remove_cover']);

        if ($request->hasFile('cover')) {
            $this->deleteCover($book);
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        } elseif ($request->boolean('remove_cover')) {
            $this->deleteCover($book);
            $data['cover'] = null;
        }

        $book->update($data);

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Book $book)
    {
        if ($book->loans()->whereNull('returned_at')->exists()) {
            return back()->with('error', 'Buku masih dipinjam, tidak bisa dihapus.');
        }

        $this->deleteCover($book);
        $book->delete();

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil dihapus.');
    }

    private function deleteCover(Book $book): void
    {
        if ($book->cover) {
            Storage::disk('public')->delete($book->cover);
        }
    }
}