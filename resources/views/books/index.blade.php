@extends('layouts.app')

@section('title', 'Books - University Library Portal')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h2><i class="fas fa-book-open me-3"></i>Books Management</h2>
        <p class="mb-0 opacity-75">Manage your library's book collection</p>
    </div>
    <a href="{{ route('books.create') }}" class="btn btn-light btn-lg">
        <i class="fas fa-plus me-2"></i>Add New Book
    </a>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body text-center">
                <i class="fas fa-book fa-2x text-primary mb-2"></i>
                <h4 class="fw-bold">{{ $books->total() }}</h4>
                <p class="text-muted mb-0">Total Books</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body text-center">
                <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                <h4 class="fw-bold">{{ $books->where('available_copies', '>', 0)->count() }}</h4>
                <p class="text-muted mb-0">Available</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body text-center">
                <i class="fas fa-clock fa-2x text-warning mb-2"></i>
                <h4 class="fw-bold">{{ $books->sum(function($book) { return $book->total_copies - $book->available_copies; }) }}</h4>
                <p class="text-muted mb-0">Borrowed</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body text-center">
                <i class="fas fa-tags fa-2x text-info mb-2"></i>
                <h4 class="fw-bold">{{ $books->unique('category')->count() }}</h4>
                <p class="text-muted mb-0">Categories</p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        @if($books->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Book Details</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th class="text-center">Status</th>
                            <th class="text-center pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($books as $book)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-book me-3">
                                            <div class="bg-primary text-white rounded-3 d-flex align-items-center justify-content-center" 
                                                 style="width: 50px; height: 50px; font-size: 1.2rem; font-weight: bold;">
                                                {{ strtoupper(substr($book->title, 0, 1)) }}
                                            </div>
                                        </div>
                                        <div>
                                            <h6 class="mb-1 fw-bold">{{ $book->title }}</h6>
                                            @if($book->publication_year)
                                                <small class="text-muted">Published: {{ $book->publication_year }}</small><br>
                                            @endif
                                            <small class="text-muted">ISBN: {{ $book->isbn }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-semibold">{{ $book->author }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary rounded-pill">{{ $book->category }}</span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex flex-column align-items-center">
                                        @if($book->available_copies > 0)
                                            <span class="badge bg-success rounded-pill mb-1">Available</span>
                                            <small class="text-muted">{{ $book->available_copies }}/{{ $book->total_copies }} copies</small>
                                        @else
                                            <span class="badge bg-danger rounded-pill mb-1">Out of Stock</span>
                                            <small class="text-muted">{{ $book->total_copies }} total copies</small>
                                        @endif
                                    </div>
                                </td>
                                <td class="text-center pe-4">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('books.show', $book) }}" 
                                           class="btn btn-outline-info btn-sm" 
                                           title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('books.edit', $book) }}" 
                                           class="btn btn-outline-warning btn-sm"
                                           title="Edit Book">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @if($book->available_copies > 0)
                                            <a href="{{ route('borrowings.create', ['book_id' => $book->id]) }}" 
                                               class="btn btn-outline-success btn-sm"
                                               title="Borrow Book">
                                                <i class="fas fa-handshake"></i>
                                            </a>
                                        @endif
                                        <form action="{{ route('books.destroy', $book) }}" method="POST" 
                                              style="display: inline;" 
                                              onsubmit="return confirm('Are you sure you want to delete this book?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm"
                                                    title="Delete Book">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($books->hasPages())
                <div class="card-footer bg-transparent">
                    <div class="d-flex justify-content-center">
                        {{ $books->links() }}
                    </div>
                </div>
            @endif
        @else
            <div class="empty-state">
                <i class="fas fa-book-open"></i>
                <h4 class="mt-3 mb-2">No Books Found</h4>
                <p class="text-muted mb-4">Your library is empty. Start by adding your first book to begin building your collection.</p>
                <a href="{{ route('books.create') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus me-2"></i>Add First Book
                </a>
            </div>
        @endif
    </div>
</div>
@endsection