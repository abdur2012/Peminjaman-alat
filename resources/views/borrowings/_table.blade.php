@if($borrowings->count())
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Peminjam</th>
                    <th>Alat</th>
                    <th>Qty</th>
                    <th>Tanggal Peminjaman</th>
                    <th>Harus Dikembalikan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($borrowings as $borrowing)
                    <tr>
                        <td>
                            @if(auth()->user()->isAdmin() || auth()->user()->isOfficer())
                                <strong>{{ $borrowing->user->name }}</strong>
                                <br><small class="text-muted">{{ $borrowing->user->email }}</small>
                            @else
                                <strong>{{ $borrowing->item->name }}</strong>
                            @endif
                        </td>
                        <td>{{ $borrowing->item->name }}</td>
                        <td><span class="badge bg-info">{{ $borrowing->quantity }}</span></td>
                        <td>{{ $borrowing->borrow_date->format('d/m/Y') }}</td>
                        <td>
                            {{ $borrowing->due_date->format('d/m/Y') }}
                            @if($borrowing->status === 'borrowed' && $borrowing->isOverdue())
                                <br><span class="badge bg-danger">OVERDUE {{ $borrowing->getDaysOverdue() }} hari</span>
                            @endif
                        </td>
                        <td>
                            @if($borrowing->status === 'pending')
                                <span class="badge bg-warning">Pending</span>
                            @elseif($borrowing->status === 'approved')
                                <span class="badge bg-info">Approved</span>
                            @elseif($borrowing->status === 'borrowed')
                                <span class="badge bg-primary">Borrowed</span>
                            @elseif($borrowing->status === 'returned')
                                <span class="badge bg-success">Returned</span>
                            @elseif($borrowing->status === 'rejected')
                                <span class="badge bg-danger">Rejected</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('borrowings.show', $borrowing) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i>
                            </a>
                            
                            @if(auth()->user()->isAdmin() || auth()->user()->isOfficer())
                                @if($borrowing->status === 'pending')
                                    <form action="{{ route('borrowings.approve', $borrowing) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success" title="Approve">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('borrowings.reject', $borrowing) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger" title="Reject">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                @elseif($borrowing->status === 'approved')
                                    <form action="{{ route('borrowings.confirmBorrow', $borrowing) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-primary" title="Confirm Borrow">
                                            <i class="fas fa-check-circle"></i>
                                        </button>
                                    </form>
                                @elseif($borrowing->status === 'borrowed')
                                    <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success" title="Return Item">
                                            <i class="fas fa-undo"></i>
                                        </button>
                                    </form>
                                @endif
                            @elseif(auth()->user()->isBorrower())
                                @if($borrowing->status === 'pending')
                                    <a href="{{ route('borrowings.edit', $borrowing) }}" class="btn btn-sm btn-outline-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('borrowings.destroy', $borrowing) }}" method="POST" style="display:inline;" onclick="return confirm('Hapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <div class="alert alert-info text-center py-5">
        <i class="fas fa-info-circle fa-2x mb-2"></i>
        <p>Tidak ada data peminjaman</p>
    </div>
@endif
