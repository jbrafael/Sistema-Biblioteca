<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookApiController extends Controller
{
    public function index() {
        return response()->json(Book::with(['author', 'category', 'publisher'])->get(), 200);
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author_id' => 'required|exists:authors,id',
            'category_id' => 'required|exists:categories,id',
            'publisher_id' => 'required|exists:publishers,id',
            'pages' => 'required|integer',
        ]);
        $book = Book::create($validated);
        return response()->json($book, 201);
    }

    public function show(Book $book) {
        return response()->json($book->load(['author', 'category', 'publisher']), 200);
    }

    public function update(Request $request, Book $book) {
        $book->update($request->all());
        return response()->json($book, 200);
    }

    public function destroy(Book $book) {
        $book->delete();
        return response()->json(null, 204);
    }
}
