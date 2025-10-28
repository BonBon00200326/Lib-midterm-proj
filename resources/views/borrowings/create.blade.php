@extends('layouts.app')

@section('title', 'New Borrowing - University Library Portal')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-plus"></i> New Book Borrowing</h4>
            </div>
            <div class="card-body">
                @if($availableBooks->count() == 0)
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>No books available for borrowing!</strong>
                        <br>
                        Please add books to the library first or wait for books to be returned.
                        <br>
                        <a href="{{ route('books.create') }}" class="btn btn-primary btn-sm mt-2">Add New Book</a>
                    </div>
                @else
                    <form action="{{ route('borrowings.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="book_id" class="form-label">Select Book *</label>
                            <select class="form-control @error('book_id') is-invalid @enderror" 
                                    id="book_id" name="book_id" required>
                                <option value="">-- Choose a book --</option>
                                @foreach($availableBooks as $book)
                                    <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                                        {{ $book->title }} by {{ $book->author }} 
                                        (Available: {{ $book->available_copies }}/{{ $book->total_copies }})
                                    </option>
                                @endforeach
                            </select>
                            @error('book_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="borrower_name" class="form-label">Borrower Name *</label>
                                <input type="text" class="form-control @error('borrower_name') is-invalid @enderror" 
                                       id="borrower_name" name="borrower_name" value="{{ old('borrower_name') }}" required>
                                @error('borrower_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="borrower_email" class="form-label">Borrower Email *</label>
                                <input type="email" class="form-control @error('borrower_email') is-invalid @enderror" 
                                       id="borrower_email" name="borrower_email" value="{{ old('borrower_email') }}" required>
                                @error('borrower_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="borrowed_date" class="form-label">Borrowed Date *</label>
                                <input type="date" class="form-control @error('borrowed_date') is-invalid @enderror" 
                                       id="borrowed_date" name="borrowed_date" 
                                       value="{{ old('borrowed_date', date('Y-m-d')) }}" 
                                       max="{{ date('Y-m-d') }}" required>
                                @error('borrowed_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="due_date" class="form-label">Due Date *</label>
                                <input type="date" class="form-control @error('due_date') is-invalid @enderror" 
                                       id="due_date" name="due_date" 
                                       value="{{ old('due_date', date('Y-m-d', strtotime('+14 days'))) }}" 
                                       min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                                @error('due_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Standard loan period is 14 days</small>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Create Borrowing
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
// Auto-calculate due date when borrowed date changes
document.getElementById('borrowed_date').addEventListener('change', function() {
    const borrowedDate = new Date(this.value);
    const dueDate = new Date(borrowedDate.getTime() + (14 * 24 * 60 * 60 * 1000)); // Add 14 days
    document.getElementById('due_date').value = dueDate.toISOString().split('T')[0];
});
</script>
@endsection