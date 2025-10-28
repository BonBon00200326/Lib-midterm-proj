@extends('layouts.app')

@section('title', $book->title . ' - University Library Portal')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4><i class="fas fa-book"></i> Book Details</h4>
                <div class="btn-group">
                    <a href="{{ route('books.edit', $book) }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="{{ route('books.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <h3>{{ $book->title }}</h3>
                        @if($book->publication_year)
                            <p class="text-muted">Published in {{ $book->publication_year }}</p>
                        @endif
                    </div>
                    <div class="col-md-4">
                        <span class="badge {{ $book->available_copies > 0 ? 'bg-success' : 'bg-danger' }} fs-6">
                            {{ $book->available_copies > 0 ? 'Available' : 'Out of Stock' }}
                        </span>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Author:</strong> {{ $book->author }}</p>
                        <p><strong>Category:</strong> <span class="badge bg-secondary">{{ $book->category }}</span></p>
                        <p><strong>ISBN:</strong> <code>{{ $book->isbn }}</code></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Total Copies:</strong> {{ $book->total_copies }}</p>
                        <p><strong>Available Copies:</strong> {{ $book->available_copies }}</p>
                        <p><strong>Currently Borrowed:</strong> {{ $book->total_copies - $book->available_copies }}</p>
                    </div>
                </div>

                @if($book->available_copies > 0)
                    <div class="mt-3">
                        <a href="{{ route('borrowings.create', ['book_id' => $book->id]) }}" class="btn btn-primary">
                            <i class="fas fa-handshake"></i> Borrow This Book
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-history"></i> Borrowing History</h5>
            </div>
            <div class="card-body">
                @if($book->borrowings && $book->borrowings->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($book->borrowings->take(5) as $borrowing)
                            <div class="list-group-item px-0">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="ms-2 me-auto">
                                        <div class="fw-bold">{{ $borrowing->borrower_name }}</div>
                                        <small class="text-muted">{{ $borrowing->borrowed_date->format('M d, Y') }}</small>
                                    </div>
                                    @if($borrowing->status === 'returned')
                                        <span class="badge bg-success">Returned</span>
                                    @elseif($borrowing->status === 'overdue')
                                        <span class="badge bg-danger">Overdue</span>
                                    @else
                                        <span class="badge bg-warning">Borrowed</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if($book->borrowings->count() > 5)
                        <div class="mt-2">
                            <small class="text-muted">And {{ $book->borrowings->count() - 5 }} more...</small>
                        </div>
                    @endif
                @else
                    <p class="text-muted">No borrowing history yet.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection