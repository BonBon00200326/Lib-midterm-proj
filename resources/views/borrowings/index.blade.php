@extends('layouts.app')

@section('title', 'Borrowings - University Library Portal')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h2><i class="fas fa-handshake me-3"></i>Borrowings Management</h2>
        <p class="mb-0 opacity-75">Track all book borrowings and returns</p>
    </div>
    <a href="{{ route('borrowings.create') }}" class="btn btn-light btn-lg">
        <i class="fas fa-plus me-2"></i>New Borrowing
    </a>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body text-center">
                <i class="fas fa-handshake fa-2x text-primary mb-2"></i>
                <h4 class="fw-bold">{{ $borrowings->total() }}</h4>
                <p class="text-muted mb-0">Total Borrowings</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body text-center">
                <i class="fas fa-clock fa-2x text-warning mb-2"></i>
                <h4 class="fw-bold">{{ $borrowings->where('status', 'borrowed')->count() }}</h4>
                <p class="text-muted mb-0">Active</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body text-center">
                <i class="fas fa-exclamation-triangle fa-2x text-danger mb-2"></i>
                <h4 class="fw-bold">{{ $borrowings->where('status', 'overdue')->count() }}</h4>
                <p class="text-muted mb-0">Overdue</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body text-center">
                <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                <h4 class="fw-bold">{{ $borrowings->where('status', 'returned')->count() }}</h4>
                <p class="text-muted mb-0">Returned</p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        @if($borrowings->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Book & Borrower</th>
                            <th class="text-center">Timeline</th>
                            <th class="text-center">Status</th>
                            <th class="text-center pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($borrowings as $borrowing)
                            <tr class="{{ $borrowing->status === 'overdue' ? 'table-danger' : '' }}">
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-borrowing me-3">
                                            <div class="bg-{{ $borrowing->status === 'returned' ? 'success' : ($borrowing->status === 'overdue' ? 'danger' : 'warning') }} text-white rounded-3 d-flex align-items-center justify-content-center" 
                                                 style="width: 50px; height: 50px;">
                                                <i class="fas fa-{{ $borrowing->status === 'returned' ? 'check' : ($borrowing->status === 'overdue' ? 'exclamation' : 'clock') }}"></i>
                                            </div>
                                        </div>
                                        <div>
                                            <h6 class="mb-1 fw-bold">{{ $borrowing->book->title }}</h6>
                                            <small class="text-muted">by {{ $borrowing->book->author }}</small><br>
                                            <div class="mt-1">
                                                <strong>{{ $borrowing->borrower_name }}</strong><br>
                                                <small class="text-muted">{{ $borrowing->borrower_email }}</small>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex flex-column align-items-center">
                                        <small class="text-muted">Borrowed</small>
                                        <strong>{{ $borrowing->borrowed_date->format('M d, Y') }}</strong>
                                        <hr class="my-1" style="width: 30px;">
                                        <small class="text-muted">Due</small>
                                        <strong class="{{ $borrowing->status === 'overdue' ? 'text-danger' : '' }}">
                                            {{ $borrowing->due_date->format('M d, Y') }}
                                        </strong>
                                        @if($borrowing->returned_date)
                                            <hr class="my-1" style="width: 30px;">
                                            <small class="text-muted">Returned</small>
                                            <strong class="text-success">{{ $borrowing->returned_date->format('M d, Y') }}</strong>
                                        @endif
                                    </div>
                                </td>
                                <td class="text-center">
                                    @if($borrowing->status === 'returned')
                                        <span class="badge bg-success rounded-pill px-3 py-2">
                                            <i class="fas fa-check me-1"></i> Returned
                                        </span>
                                    @elseif($borrowing->status === 'overdue')
                                        <span class="badge bg-danger rounded-pill px-3 py-2">
                                            <i class="fas fa-exclamation-triangle me-1"></i> Overdue
                                        </span>
                                        <br>
                                        <small class="text-danger mt-1">
                                            {{ now()->diffInDays($borrowing->due_date) }} days late
                                        </small>
                                    @else
                                        <span class="badge bg-warning rounded-pill px-3 py-2">
                                            <i class="fas fa-clock me-1"></i> Borrowed
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center pe-4">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('borrowings.show', $borrowing) }}" 
                                           class="btn btn-outline-info btn-sm" 
                                           title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($borrowing->status !== 'returned')
                                            <a href="{{ route('borrowings.edit', $borrowing) }}" 
                                               class="btn btn-outline-warning btn-sm"
                                               title="Edit Borrowing">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-outline-success btn-sm" 
                                                        onclick="return confirm('Mark this book as returned?')"
                                                        title="Return Book">
                                                    <i class="fas fa-undo"></i>
                                                </button>
                                            </form>
                                        @endif
                                        <form action="{{ route('borrowings.destroy', $borrowing) }}" method="POST" 
                                              style="display: inline;" 
                                              onsubmit="return confirm('Are you sure you want to delete this borrowing record?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm"
                                                    title="Delete Record">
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

            @if($borrowings->hasPages())
                <div class="card-footer bg-transparent">
                    <div class="d-flex justify-content-center">
                        {{ $borrowings->links() }}
                    </div>
                </div>
            @endif
        @else
            <div class="empty-state">
                <i class="fas fa-handshake"></i>
                <h4 class="mt-3 mb-2">No Borrowings Found</h4>
                <p class="text-muted mb-4">No books have been borrowed yet. Start by creating your first borrowing record.</p>
                <a href="{{ route('borrowings.create') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus me-2"></i>Create First Borrowing
                </a>
            </div>
        @endif
    </div>
</div>
@endsection@extends('layouts.app')

@section('title', 'Borrowings - Library TPS')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-handshake"></i> Borrowings Management</h2>
    <a href="{{ route('borrowings.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> New Borrowing
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if($borrowings->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Book</th>
                            <th>Borrower</th>
                            <th>Borrowed Date</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($borrowings as $borrowing)
                            <tr>
                                <td>
                                    <strong>{{ $borrowing->book->title }}</strong>
                                    <br>
                                    <small class="text-muted">by {{ $borrowing->book->author }}</small>
                                </td>
                                <td>
                                    <strong>{{ $borrowing->borrower_name }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $borrowing->borrower_email }}</small>
                                </td>
                                <td>{{ $borrowing->borrowed_date->format('M d, Y') }}</td>
                                <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
                                <td>
                                    @if($borrowing->status === 'returned')
                                        <span class="badge bg-success">
                                            <i class="fas fa-check"></i> Returned
                                        </span>
                                    @elseif($borrowing->status === 'overdue')
                                        <span class="badge bg-danger">
                                            <i class="fas fa-exclamation-triangle"></i> Overdue
                                        </span>
                                    @else
                                        <span class="badge bg-warning">
                                            <i class="fas fa-clock"></i> Borrowed
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('borrowings.show', $borrowing) }}" class="btn btn-outline-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($borrowing->status !== 'returned')
                                            <a href="{{ route('borrowings.edit', $borrowing) }}" class="btn btn-outline-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-outline-success" 
                                                        onclick="return confirm('Mark this book as returned?')">
                                                    <i class="fas fa-undo"></i>
                                                </button>
                                            </form>
                                        @endif
                                        <form action="{{ route('borrowings.destroy', $borrowing) }}" method="POST" style="display: inline;" 
                                              onsubmit="return confirm('Are you sure you want to delete this borrowing record?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger">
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

            {{ $borrowings->links() }}
        @else
            <div class="text-center py-4">
                <i class="fas fa-handshake fa-3x text-muted mb-3"></i>
                <h4>No Borrowings Found</h4>
                <p class="text-muted">Start by creating your first borrowing record.</p>
                <a href="{{ route('borrowings.create') }}" class="btn btn-primary">Create First Borrowing</a>
            </div>
        @endif
    </div>
</div>
@endsection