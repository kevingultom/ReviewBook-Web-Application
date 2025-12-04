<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Models\Book;
use App\Models\Genre;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;
use App\Http\Middleware\IsAdmin;

class BookController extends Controller implements HasMiddleware
{
    public static function middleware()
    {
        return [
            new Middleware('auth', except: ['index', 'show']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Book::with('genre');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('genre')) {
            $query->where('genre_id', $request->genre);
        }

        $book = $query->get();
        $genres = Genre::all();

        return view('book.tampil', [
            'book' => $book,
            'genres' => $genres,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $genres = Genre::all();
        return view('book.tambah', ['genres' => $genres]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'required|string',
            'image' => 'required|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'stok' => 'required|integer|min:0',
            'genre_id' => 'required|exists:genres,id',
        ]);

        $newImageName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('images'), $newImageName);

        Book::create([
            'title' => $request->title,
            'summary' => $request->summary,
            'image' => $newImageName,
            'stok' => $request->stok,
            'genre_id' => $request->genre_id,
        ]);

        return redirect('/book')->with('success', 'Buku berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $book = Book::with('genre', 'comments')->find($id);

        if (!$book) {
            return redirect('/book')->with('error', 'Buku tidak ditemukan.');
        }

        return view('book.detail', ['book' => $book]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $book = Book::find($id);
        if (!$book) {
            return redirect('/book')->with('error', 'Buku tidak ditemukan.');
        }

        $genres = Genre::all();
        return view('book.edit', ['book' => $book, 'genres' => $genres]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'required|string',
            'image' => 'nullable|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'stok' => 'required|integer|min:0',
            'genre_id' => 'required|exists:genres,id',
        ]);

        $book = Book::find($id);
        if (!$book) {
            return redirect('/book')->with('error', 'Buku tidak ditemukan.');
        }

        if ($request->hasFile('image')) {
            if (File::exists(public_path('images/' . $book->image))) {
                File::delete(public_path('images/' . $book->image));
            }

            $newImageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $newImageName);
            $book->image = $newImageName;
        }

        $book->title = $request->title;
        $book->summary = $request->summary;
        $book->stok = $request->stok;
        $book->genre_id = $request->genre_id;
        $book->save();

        return redirect('/book')->with('success', 'Buku berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $book = Book::find($id);
        if (!$book) {
            return redirect('/book')->with('error', 'Buku tidak ditemukan.');
        }

        if (File::exists(public_path('images/' . $book->image))) {
            File::delete(public_path('images/' . $book->image));
        }

        $book->delete();

        return redirect('/book')->with('success', 'Buku berhasil dihapus.');
    }
}
