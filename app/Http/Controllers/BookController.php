<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // Display all books
    public function index()
    {
        $books = Book::withCount('activeBorrowings')->paginate(10);
        return view('books.index', compact('books'));
    }

    // Show create form
    public function create()
    {
        return view('books.create');
    }

    // Store new book
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|string|size:13|unique:books',
            'category' => 'required|string|max:100',
            'total_copies' => 'required|integer|min:1',
            'publication_year' => 'nullable|integer|min:1000|max:' . date('Y')
        ]);

        $validated['available_copies'] = $validated['total_copies'];
        
        Book::create($validated);

        return redirect()->route('books.index')->with('success', 'Book created successfully!');
    }

    // Show single book
    public function show(Book $book)
    {
        $book->load(['borrowings' => function($query) {
            $query->latest();
        }]);
        return view('books.show', compact('book'));
    }

    // Show edit form
    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    // Update book
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|string|size:13|unique:books,isbn,' . $book->id,
            'category' => 'required|string|max:100',
            'total_copies' => 'required|integer|min:1',
            'publication_year' => 'nullable|integer|min:1000|max:' . date('Y')
        ]);

        // Adjust available copies if total copies changed
        $copyDifference = $validated['total_copies'] - $book->total_copies;
        $validated['available_copies'] = max(0, $book->available_copies + $copyDifference);

        $book->update($validated);

        return redirect()->route('books.show', $book)->with('success', 'Book updated successfully!');
    }

    // Delete book
    public function destroy(Book $book)
    {
        if ($book->activeBorrowings()->exists()) {
            return redirect()->route('books.index')->with('error', 'Cannot delete book with active borrowings!');
        }

        $book->delete();
        return redirect()->route('books.index')->with('success', 'Book deleted successfully!');
    }
}