@extends('layouts.app')

@section('title', 'Borrowing Details - University Library Portal')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4><i class="fas fa-handshake"></i> Borrowing Details</h4>
                <div class="btn-group">
                    @if($borrowing->status !== 'returned')
                        <a href="{{ route('borrowings.edit', $borrowing) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success btn-sm" 
                                    onclick="return confirm('Mark this book as returned?')">
                                <i class="fas fa-undo"></i> Return Book
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('borrowings.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Status Badge -->
                <div class="mb-4 text-center">
                    @if($borrowing->status === 'returned')
                        <span class="badge bg-success fs-5 px-4 py-2">
                            <i class="fas fa-check"></i> Book Returned
                        </span>
                    @elseif($borrowing->status === 'overdue')
                        <span class="badge bg-danger fs-5 px-4 py-2">
                            <i class="fas fa-exclamation-triangle"></i> Overdue
                        </span>
                    @else
                        <span class="badge bg-warning fs-5 px-4 py-2">
                            <i class="fas fa-clock"></i> Currently Borrowed
                        </span>
                    @endif
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <h5><i class="fas fa-book"></i> Book Information</h5>
                        <p><strong>Title:</strong> {{ $borrowing->book->title }}</p>
                        <p><strong>Author:</strong> {{ $borrowing->book->author }}</p>
                        <p><strong>ISBN:</strong> <code>{{ $borrowing->book->isbn }}</code></p>
                        <p><strong>Category:</strong> <span class="badge bg-secondary">{{ $borrowing->book->category }}</span></p>
                        <a href="{{ route('books.show', $borrowing->book) }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-eye"></i> View Book Details
                        </a>
                    </div>
                    <div class="col-md-6">
                        <h5><i class="fas fa-user"></i> Borrower Information</h5>
                        <p><strong>Name:</strong> {{ $borrowing->borrower_name }}</p>
                        <p><strong>Email:</strong> 
                            <a href="mailto:{{ $borrowing->borrower_email }}">{{ $borrowing->borrower_email }}</a>
                        </p>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-6">
                        <h5><i class="fas fa-calendar"></i> Borrowing Timeline</h5>
                        <p><strong>Borrowed Date:</strong> {{ $borrowing->borrowed_date->format('F j, Y') }}</p>
                        <p><strong>Due Date:</strong> 
                            {{ $borrowing->due_date->format('F j, Y') }}
                            @if($borrowing->status !== 'returned' && now() > $borrowing->due_date)
                                <span class="badge bg-danger ms-2">
                                    {{ now()->diffInDays($borrowing->due_date) }} days overdue
                                </span>
                            @endif
                        </p>
                        @if($borrowing->returned_date)
                            <p><strong>Returned Date:</strong> {{ $borrowing->returned_date->format('F j, Y') }}</p>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <h5><i class="fas fa-info-circle"></i> Additional Information</h5>
                        <p><strong>Borrowing Duration:</strong> 
                            {{ $borrowing->borrowed_date->diffInDays($borrowing->due_date) }} days
                        </p>
                        @if($borrowing->returned_date)
                            <p><strong>Actual Duration:</strong> 
                                {{ $borrowing->borrowed_date->diffInDays($borrowing->returned_date) }} days
                            </p>
                        @else
                            <p><strong>Days Since Borrowed:</strong> 
                                {{ $borrowing->borrowed_date->diffInDays(now()) }} days
                            </p>
                        @endif
                        <p><strong>Record Created:</strong> {{ $borrowing->created_at->format('F j, Y g:i A') }}</p>
                    </div>
                </div>

                @if($borrowing->status === 'overdue')
                    <div class="alert alert-danger mt-4">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Overdue Notice:</strong> 
                        This book is {{ now()->diffInDays($borrowing->due_date) }} days overdue. 
                        Please contact the borrower to return the book.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection