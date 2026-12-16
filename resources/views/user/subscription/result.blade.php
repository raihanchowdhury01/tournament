@extends('user.master')
@section('content')
    <h1>Hello</h1>
@endsection
{{-- @extends('user.master')

@section('content')

    <div class="container py-5">

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">

                <h3 class="mb-4">My Subscriptions</h3>

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($subscriptions->isEmpty())
                    <div class="alert alert-info">
                        You have no subscription yet.
                    </div>
                @else
                    @foreach ($tournaments as $subscription)
                        <div class="border rounded p-3 mb-3">

                            <h5>
                                {{ $subscription->plan->name ?? 'Subscription Plan' }}
                            </h5>

                            <p>
                                <strong>Start Date:</strong>
                                {{ $subscription->starts_at }}
                            </p>

                            <p>
                                <strong>Expiry Date:</strong>
                                {{ $subscription->expires_at }}
                            </p>

                            <p>
                                <strong>Subscription Status:</strong>
                                {{ ucfirst($subscription->status) }}
                            </p>

                            <p>
                                <strong>Payment Amount:</strong>
                                ৳{{ $subscription->payment->amount ?? 0 }}
                            </p>

                            <p>
                                <strong>Payment Method:</strong>
                                {{ $subscription->payment->payment_method ?? 'N/A' }}
                            </p>

                            <p>
                                <strong>Payment Status:</strong>
                                {{ ucfirst($subscription->payment->status ?? 'N/A') }}
                            </p>

                            <p>
                                <strong>Transaction ID:</strong>
                                {{ $subscription->payment->transaction_id ?? 'N/A' }}
                            </p>

                        </div>
                    @endforeach
                @endif


                <h3>Tournament Payment History</h3>

                @forelse ($tournamentPayments as $payment)
                    <div class="payment-card">

                        <h4>
                            {{ $payment->tournament?->title ?? 'Tournament Not Available' }}
                        </h4>

                        <p>
                            Amount: ৳{{ number_format($payment->amount, 2) }}
                        </p>

                        <p>
                            Payment Method: {{ $payment->payment_method }}
                        </p>

                        <p>
                            Transaction ID:
                            {{ $payment->transaction_id ?? 'Not Available' }}
                        </p>

                        <p>
                            Payment Status: {{ ucfirst($payment->status) }}
                        </p>

                        <p>
                            Payment Date:
                            {{ $payment->paid_at ?? $payment->created_at }}
                        </p>

                    </div>

                @empty

                    <p>No tournament payment history found.</p>
                @endforelse

                <a href="{{ route('home.page') }}" class="btn btn-primary">
                    Back to Home
                </a>

            </div>
        </div>

    </div>

@endsection --}}
