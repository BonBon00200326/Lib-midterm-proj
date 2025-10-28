@extends('layouts.app')

@section('title', 'Edit Borrowing - University Library Portal')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4><i class="fas fa-edit"></i> Edit Borrowing</h4>
            </div>
            <div class="card-body">
                <div class="alert alert-info mb-4">
                    <i class="fas fa-info-circle"></i>
                    <strong>Book:</strong> {{ $borrowing->book->title }} by {{ $borrowing->book->author }}
                    <br>
                    <strong>Current Status:</strong> 
                    @if($borrowing->status === 'overdue')
                        <span class="badge bg-danger">Overdue</span>
                    @else
                        <span class="badge bg-warning">Borrowed</span>
                    @endif
                </div>

                <form action="{{ route('borrowings.update', $borrowing) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="borrower_name" class="form-label">Borrower Name *</label>
                            <input type="text" class="form-control @error('borrower_name') is-invalid @enderror" 
                                   id="borrower_name" name="borrower_name" 
                                   value="{{ old('borrower_name', $borrowing->borrower_name) }}" required>
                            @error('borrower_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="borrower_email" class="form-label">Borrower Email *</label>
                            <input type="email" class="form-control @error('borrower_email') is-invalid @enderror" 
                                   id="borrower_email" name="borrower_email" 
                                   value="{{ old('borrower_email', $borrowing->borrower_email) }}" required>
                            @error('borrower_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="borrowed_date" class="form-label">Borrowed Date</label>
                            <input type="date" class="form-control" 
                                   id="borrowed_date" value="{{ $borrowing->borrowed_date->format('Y-m-d') }}" 
                                   readonly disabled>
                            <small class="form-text text-muted">Borrowed date cannot be changed</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="due_date" class="form-label">Due Date *</label>
                            <input type="date" class="form-control @error('due_date') is-invalid @enderror" 
                                   id="due_date" name="due_date" 
                                   value="{{ old('due_date', $borrowing->due_date->format('Y-m-d')) }}" 
                                   min="{{ $borrowing->borrowed_date->addDay()->format('Y-m-d') }}" required>
                            @error('due_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">
                                Original due date: {{ $borrowing->due_date->format('F j, Y') }}
                                @if($borrowing->isOverdue())
                                    <span class="text-danger">({{ now()->diffInDays($borrowing->due_date) }} days overdue)</span>
                                @endif
                            </small>
                        </div>
                    </div>

                    @if($borrowing->status === 'overdue')
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            <strong>Note:</strong> This borrowing is currently overdue. 
                            You can extend the due date or mark the book as returned.
                        </div>
                    @endif

                    <div class="d-flex justify-content-between">
                        <div>
                            <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success" 
                                        onclick="return confirm('Mark this book as returned instead of editing?')">
                                    <i class="fas fa-undo"></i> Mark as Returned
                                </button>
                            </form>
                        </div>
                        <div class="btn-group">
                            <a href="{{ route('borrowings.show', $borrowing) }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Borrowing
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection