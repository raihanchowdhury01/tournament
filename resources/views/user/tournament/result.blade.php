@extends('user.master')

@section('content')

<div class="container py-4">

    <h3 class="mb-4">My Tournament Payments</h3>

    @forelse ($tournaments as $payment)

        <div class="card mb-3">
            <div class="card-body">

                <h5>
                    {{ $payment->tournament->title ?? 'Tournament Deleted' }}
                </h5>

                <p>
                    Amount: {{ number_format($payment->amount, 2) }} BDT
                </p>
                <p>
                    Transaction ID: {{ $payment->transaction_id }}
                </p>

                <p>
                    Payment Status:
                    {{ ucfirst($payment->status) }}
                </p>

                <p>
                    Team:
                    {{ $payment->team->name ?? 'Solo' }}
                </p>
                <p>
                    Date:
                    {{ $payment->created_at->format('d M Y, h:i A') }}
                </p>

            </div>
        </div>

    @empty

        <div class="alert alert-info">
            You have no tournament payment records yet.
        </div>

    @endforelse

</div>

@endsection