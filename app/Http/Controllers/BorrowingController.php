<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BorrowingController extends Controller
{
    // Display all borrowings
    public function index()
    {
        $borrowings = Borrowing::with('book')->latest()->paginate(10);
        
        // Update overdue status
        foreach ($borrowings as $borrowing) {
            $borrowing->updateStatus();
        }

        return view('borrowings.index', compact('borrowings'));
    }

    // Show create form
    public function create()
    {
        $availableBooks = Book::where('available_copies', '>', 0)->get();
        return view('borrowings.create', compact('availableBooks'));
    }

    // Store new borrowing
    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'borrower_name' => 'required|string|max:255',
            'borrower_email' => 'required|email|max:255',
            'borrowed_date' => 'required|date|before_or_equal:today',
            'due_date' => 'required|date|after:borrowed_date'
        ]);

        $book = Book::findOrFail($validated['book_id']);
        
        if ($book->available_copies <= 0) {
            return back()->with('error', 'Book is not available for borrowing!');
        }

        // Create borrowing
        Borrowing::create($validated);

        // Decrease available copies
        $book->decrement('available_copies');

        return redirect()->route('borrowings.index')->with('success', 'Book borrowed successfully!');
    }

    // Show single borrowing
    public function show(Borrowing $borrowing)
    {
        $borrowing->load('book');
        $borrowing->updateStatus();
        return view('borrowings.show', compact('borrowing'));
    }

    // Show edit form
    public function edit(Borrowing $borrowing)
    {
        if ($borrowing->status === 'returned') {
            return redirect()->route('borrowings.show', $borrowing)->with('error', 'Cannot edit returned borrowing!');
        }

        return view('borrowings.edit', compact('borrowing'));
    }

    // Update borrowing
    public function update(Request $request, Borrowing $borrowing)
    {
        if ($borrowing->status === 'returned') {
            return redirect()->route('borrowings.show', $borrowing)->with('error', 'Cannot update returned borrowing!');
        }

        $validated = $request->validate([
            'borrower_name' => 'required|string|max:255',
            'borrower_email' => 'required|email|max:255',
            'due_date' => 'required|date|after:borrowed_date'
        ]);

        $borrowing->update($validated);
        $borrowing->updateStatus();

        return redirect()->route('borrowings.show', $borrowing)->with('success', 'Borrowing updated successfully!');
    }

    // Return book
    public function returnBook(Borrowing $borrowing)
    {
        if ($borrowing->status === 'returned') {
            return redirect()->route('borrowings.show', $borrowing)->with('error', 'Book already returned!');
        }

        $borrowing->update([
            'returned_date' => Carbon::now(),
            'status' => 'returned'
        ]);

        // Increase available copies
        $borrowing->book->increment('available_copies');

        return redirect()->route('borrowings.show', $borrowing)->with('success', 'Book returned successfully!');
    }

    // Delete borrowing
    public function destroy(Borrowing $borrowing)
    {
        if ($borrowing->status !== 'returned') {
            // Return book copies to available count
            $borrowing->book->increment('available_copies');
        }

        $borrowing->delete();
        return redirect()->route('borrowings.index')->with('success', 'Borrowing record deleted successfully!');
    }
}