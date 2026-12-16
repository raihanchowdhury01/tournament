@extends('admin.master')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-1">Tournament Management</h3>
            <p class="text-muted mb-0">
                Manage tournaments created by users
            </p>
        </div>

        <a href="{{ route('owner.dashboard') }}"
           class="btn btn-outline-secondary">
            Back to Dashboard
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Tournament Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Tournament</th>
                            <th>Created By</th>
                            <th>Mode</th>
                            <th>Entry Fee</th>
                            <th>Prize Pool</th>
                            <th>Slots</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($tournaments as $tournament)

                        <tr>
                            <td>
                                djl
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $tournament->title }}
                                </div>
                                <small class="text-muted">
                                    {{ $tournament->game }}
                                </small>
                            </td>

                            <td>
                                {{ $tournament->user->name ?? 'Deleted User' }}
                                <small class="d-block text-muted">
                                    {{ $tournament->user->userType ?? '' }}
                                </small>
                            </td>

                            <td>{{ $tournament->mode }}</td>

                            <td>৳{{ number_format($tournament->entry_fee, 2) }}</td>

                            <td>৳{{ number_format($tournament->prize_pool, 2) }}</td>

                            <td>
                                {{ $tournament->filled_slots }}
                                /
                                {{ $tournament->max_slots }}

                                @if($tournament->reserved_slots > 0)
                                    <small class="d-block text-warning">
                                        {{ $tournament->reserved_slots }} Reserved
                                    </small>
                                @endif
                            </td>

                            <td>
                                <span class="badge bg-secondary">
                                    {{ ucfirst($tournament->status) }}
                                </span>
                            </td>

                            <td>
                                <div class="d-flex gap-2">

                                    {{-- Edit --}}
                                    <a href="{{ route('admin.change', $tournament->id) }}"
                                       class="btn btn-sm btn-primary">
                                        Edit
                                    </a>

                                    {{-- Delete --}}
                                    <form action="{{ route('admin.tournament.delete', $tournament->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this tournament?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-danger">
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="text-center py-5">
                                No tournaments found.
                            </td>
                        </tr>

                    @endforelse

                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-3">
                 <i class="fas fa-chevron-left"></i><x-es-pagination :paginator="$tournaments" />
            </div>

        </div>
    </div>

</div>
@endsection