
@extends('user.master')

@section('content')

<div class="container-fluid py-3 py-md-4 px-2 px-sm-3 px-lg-4">

    <div class="container-fluid">

        <form action="{{ route('player.wallet.deposit.store') }}"
      method="POST">

    @csrf

    <input type="number"
           name="amount"
           min="1"
           max="100000"
           step="0.01"
           class="form-control"
           placeholder="Enter amount"
           required>

    <button type="submit" class="btn btn-primary">
        Continue to bKash
    </button>

</form>

        {{-- PAGE HEADER --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

            <div>
                <h3 class="text-white fw-bold mb-1">
                    <i class="bi bi-wallet2 text-primary me-2"></i>
                    My Wallet
                </h3>

                <p class="text-secondary small mb-0">
                    Manage your balance and transactions.
                </p>
            </div>

            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill">
                {{ $wallet->currency }}
            </span>

        </div>

        {{-- BALANCE CARDS --}}
        <div class="row g-3 mb-4">

            {{-- AVAILABLE BALANCE --}}
            <div class="col-12 col-lg-5">

                <div class="card bg-primary text-white border-0 rounded-4 shadow h-100">

                    <div class="card-body p-3 p-md-4">

                        <div class="d-flex justify-content-between align-items-center">

                            <span class="small fw-semibold text-white-50">
                                AVAILABLE BALANCE
                            </span>

                            <i class="bi bi-wallet2 fs-2"></i>

                        </div>

                        <h1 class="fw-bold my-3 text-break">
                            ৳{{ number_format((float) $wallet->balance, 2) }}
                        </h1>

                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill"></i>
                            <small class="text-white-50">
                                Money available for use
                            </small>
                        </div>

                    </div>

                </div>

            </div>


            {{-- LOCKED BALANCE --}}
            <div class="col-6 col-lg-3">

                <div class="card bg-dark border-secondary rounded-4 h-100">

                    <div class="card-body p-3 p-md-4">

                        <div class="d-flex align-items-center justify-content-between mb-3">

                            <div class="rounded-3 bg-warning bg-opacity-10 text-warning p-2">
                                <i class="bi bi-lock fs-5"></i>
                            </div>

                        </div>

                        <p class="text-secondary small mb-2">
                            Locked Balance
                        </p>

                        <h4 class="text-white fw-bold mb-2 text-break">
                            ৳{{ number_format((float) $wallet->locked_balance, 2) }}
                        </h4>

                        <small class="text-secondary">
                            Pending withdrawals
                        </small>

                    </div>

                </div>

            </div>


            {{-- TOTAL BALANCE --}}
            <div class="col-6 col-lg-4">

                <div class="card bg-dark border-secondary rounded-4 h-100">

                    <div class="card-body p-3 p-md-4">

                        <div class="d-flex align-items-center justify-content-between mb-3">

                            <div class="rounded-3 bg-success bg-opacity-10 text-success p-2">
                                <i class="bi bi-cash-stack fs-5"></i>
                            </div>

                        </div>

                        <p class="text-secondary small mb-2">
                            Total Balance
                        </p>

                        <h4 class="text-white fw-bold mb-2 text-break">
                            ৳{{ number_format(
                                (float) $wallet->balance +
                                (float) $wallet->locked_balance,
                                2
                            ) }}
                        </h4>

                        <small class="text-secondary">
                            Available + Locked
                        </small>

                    </div>

                </div>

            </div>

        </div>


        {{-- WALLET ACTIONS --}}
        <div class="row g-3 mb-4">

            {{-- ADD MONEY --}}
            <div class="col-12 col-sm-6">

                <div class="card bg-dark border-secondary rounded-4 h-100">

                    <div class="card-body p-3 p-md-4">

                        <div class="d-flex align-items-center gap-3">

                            <div class="rounded-3 bg-success bg-opacity-10 text-success p-3">
                                <i class="bi bi-plus-lg fs-4"></i>
                            </div>

                            <div class="flex-grow-1">

                                <h6 class="text-white fw-bold mb-1">
                                    Add Money
                                </h6>

                                <small class="text-secondary">
                                    Deposit to wallet
                                </small>

                            </div>

                        </div>

                        <div class="mt-3">
                            <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-2">
                                <i class="bi bi-clock me-1"></i>
                                Coming Soon
                            </span>
                        </div>

                    </div>

                </div>

            </div>


            {{-- WITHDRAW --}}
            <div class="col-12 col-sm-6">

                <div class="card bg-dark border-secondary rounded-4 h-100">

                    <div class="card-body p-3 p-md-4">

                        <div class="d-flex align-items-center gap-3">

                            <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3">
                                <i class="bi bi-arrow-up-right fs-4"></i>
                            </div>

                            <div class="flex-grow-1">

                                <h6 class="text-white fw-bold mb-1">
                                    Withdraw
                                </h6>

                                <small class="text-secondary">
                                    Withdraw your money
                                </small>

                            </div>

                        </div>

                        <div class="mt-3">
                            <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-2">
                                <i class="bi bi-clock me-1"></i>
                                Coming Soon
                            </span>
                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- TRANSACTION HISTORY --}}
        <div class="card bg-dark border-secondary rounded-4 shadow-sm">

            <div class="card-body p-3 p-md-4">

                {{-- TRANSACTION HEADER --}}
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

                    <div>

                        <h5 class="text-white fw-bold mb-1">
                            <i class="bi bi-clock-history text-primary me-2"></i>
                            Transaction History
                        </h5>

                        <small class="text-secondary">
                            Your recent wallet activities
                        </small>

                    </div>

                    <span class="badge bg-secondary-subtle text-secondary border border-secondary rounded-pill px-3 py-2">
                        {{ $transactions->total() }} Transactions
                    </span>

                </div>


                @forelse ($transactions as $transaction)

                    @php

                        $isCredit = $transaction->direction === 'credit';

                        $typeLabels = [
                            'deposit' => 'Deposit',
                            'withdrawal' => 'Withdrawal',
                            'entry_fee' => 'Tournament Entry Fee',
                            'prize' => 'Tournament Prize',
                            'kill_reward' => 'Kill Reward',
                            'refund' => 'Refund',
                            'admin_credit' => 'Admin Credit',
                            'admin_debit' => 'Admin Debit',
                        ];

                        $statusClasses = [
                            'completed' => 'success',
                            'pending' => 'warning',
                            'failed' => 'danger',
                            'reversed' => 'secondary',
                        ];

                        $statusColor = $statusClasses[$transaction->status] ?? 'secondary';

                    @endphp


                    {{-- TRANSACTION ITEM --}}
                    <a href="{{ route('player.wallet.show', $transaction->transaction_id) }}"
                       class="d-block text-decoration-none border-bottom border-secondary py-3 px-2 rounded-3">

                        <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center gap-3">

                            {{-- TRANSACTION ICON --}}
                            <div class="flex-shrink-0">

                                <div class="rounded-3 p-3
                                    {{ $isCredit
                                        ? 'bg-success bg-opacity-10 text-success'
                                        : 'bg-danger bg-opacity-10 text-danger' }}">

                                    <i class="bi {{ $isCredit
                                        ? 'bi-arrow-down-left'
                                        : 'bi-arrow-up-right' }} fs-5"></i>

                                </div>

                            </div>


                            {{-- TRANSACTION DETAILS --}}
                            <div class="flex-grow-1 overflow-hidden w-100">

                                <h6 class="text-white fw-semibold mb-1 text-break">

                                    {{ $typeLabels[$transaction->type] ?? ucfirst($transaction->type) }}

                                </h6>

                                <small class="text-secondary d-block mb-2">

                                    <i class="bi bi-calendar3 me-1"></i>

                                    {{ $transaction->created_at->format('d M Y, h:i A') }}

                                </small>

                                <span class="badge bg-{{ $statusColor }}-subtle text-{{ $statusColor }} rounded-pill">

                                    {{ ucfirst($transaction->status) }}

                                </span>

                            </div>


                            {{-- AMOUNT --}}
                            <div class="text-sm-end w-100 flex-sm-shrink-0">

                                <h6 class="fw-bold mb-1 text-break
                                    {{ $isCredit ? 'text-success' : 'text-danger' }}">

                                    {{ $isCredit ? '+' : '-' }}৳{{ number_format((float) $transaction->amount, 2) }}

                                </h6>

                                <small class="text-secondary text-break d-block">

                                    {{ $transaction->transaction_id }}

                                </small>

                            </div>

                        </div>

                    </a>


                @empty

                    {{-- EMPTY STATE --}}
                    <div class="text-center py-5">

                        <div class="mb-3">
                            <i class="bi bi-receipt text-secondary display-3"></i>
                        </div>

                        <h6 class="text-white fw-bold">
                            No Transactions Yet
                        </h6>

                        <p class="text-secondary small mb-0">
                            Your wallet transactions will appear here.
                        </p>

                    </div>

                @endforelse


                {{-- PAGINATION --}}
                @if ($transactions->hasPages())

                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mt-4">

                        <small class="text-secondary text-center text-md-start">

                            Showing {{ $transactions->firstItem() }}
                            to {{ $transactions->lastItem() }}
                            of {{ $transactions->total() }} transactions

                        </small>

                        <div class="mw-100 overflow-auto">

                            {{ $transactions->onEachSide(1)->links('pagination::bootstrap-5') }}

                        </div>

                    </div>

                @endif

            </div>

        </div>

    </div>

</div>

@endsection