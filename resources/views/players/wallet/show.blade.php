
@extends('user.master')

@section('content')

<div class="container-fluid py-3 py-md-4 px-2 px-sm-3 px-lg-4">

    {{-- HEADER --}}
    <div class="d-flex align-items-center gap-3 mb-4">

        <a href="{{ route('player.wallet.index') }}"
           class="btn btn-dark border-secondary rounded-3 flex-shrink-0">
            <i class="bi bi-arrow-left"></i>
        </a>

        <div class="min-width-0">
            <h4 class="text-white fw-bold mb-1">
                Transaction Details
            </h4>
            <small class="text-secondary">
                Complete transaction information
            </small>
        </div>

    </div>

    @php
        $isCredit = $transaction->direction === 'credit';

        $typeLabels = [
            'deposit' => 'Wallet Deposit',
            'withdrawal' => 'Wallet Withdrawal',
            'entry_fee' => 'Tournament Entry Fee',
            'prize' => 'Tournament Prize',
            'kill_reward' => 'Kill Reward',
            'refund' => 'Wallet Refund',
            'admin_credit' => 'Admin Credit',
            'admin_debit' => 'Admin Debit',
        ];

        $statusClasses = [
            'completed' => 'success',
            'pending' => 'warning',
            'failed' => 'danger',
            'reversed' => 'secondary',
        ];

        $statusClass = $statusClasses[$transaction->status] ?? 'secondary';
    @endphp


    {{-- MAIN CARD --}}
    <div class="row justify-content-center">

        <div class="col-12 col-xl-9 col-xxl-8">

            <div class="card bg-dark border-secondary rounded-4 shadow-sm">

                <div class="card-body p-3 p-sm-4 p-md-5">

                    {{-- TRANSACTION SUMMARY --}}
                    <div class="text-center py-3">

                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle p-4 mb-3
                            {{ $isCredit ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' }}">

                            <i class="bi {{ $isCredit ? 'bi-arrow-down-left' : 'bi-arrow-up-right' }} fs-1"></i>

                        </div>

                        <h2 class="text-white fw-bold mb-2 text-break">
                            {{ $isCredit ? '+' : '-' }}৳{{ number_format((float) $transaction->amount, 2) }}
                        </h2>

                        <h6 class="text-white mb-3">
                            {{ $typeLabels[$transaction->type] ?? ucfirst($transaction->type) }}
                        </h6>

                        <span class="badge bg-{{ $statusClass }}-subtle text-{{ $statusClass }} border border-{{ $statusClass }}-subtle rounded-pill px-3 py-2">
                            <i class="bi bi-circle-fill me-1 small"></i>
                            {{ ucfirst($transaction->status) }}
                        </span>

                    </div>


                    <hr class="border-secondary my-4">


                    {{-- TRANSACTION INFORMATION --}}
                    <div class="mb-4">

                        <h6 class="text-white fw-bold mb-3">
                            <i class="bi bi-receipt text-primary me-2"></i>
                            Transaction Information
                        </h6>

                        <div class="d-flex justify-content-between align-items-start gap-3 border-bottom border-secondary py-3">

                            <span class="text-secondary small flex-shrink-0">
                                Transaction ID
                            </span>

                            <strong class="text-white small text-end text-break">
                                {{ $transaction->transaction_id }}
                            </strong>

                        </div>

                        <div class="d-flex justify-content-between align-items-start gap-3 border-bottom border-secondary py-3">

                            <span class="text-secondary small">
                                Transaction Type
                            </span>

                            <strong class="text-white small text-end">
                                {{ $typeLabels[$transaction->type] ?? ucfirst($transaction->type) }}
                            </strong>

                        </div>

                        <div class="d-flex justify-content-between align-items-center gap-3 border-bottom border-secondary py-3">

                            <span class="text-secondary small">
                                Direction
                            </span>

                            <strong class="small {{ $isCredit ? 'text-success' : 'text-danger' }}">
                                <i class="bi {{ $isCredit ? 'bi-arrow-down-left' : 'bi-arrow-up-right' }} me-1"></i>
                                {{ ucfirst($transaction->direction) }}
                            </strong>

                        </div>

                        <div class="d-flex justify-content-between align-items-center gap-3 border-bottom border-secondary py-3">

                            <span class="text-secondary small">
                                Amount
                            </span>

                            <strong class="text-white small">
                                ৳{{ number_format((float) $transaction->amount, 2) }}
                            </strong>

                        </div>

                        <div class="d-flex justify-content-between align-items-start gap-3 border-bottom border-secondary py-3">

                            <span class="text-secondary small">
                                Date & Time
                            </span>

                            <strong class="text-white small text-end">
                                {{ $transaction->created_at->format('d M Y, h:i:s A') }}
                            </strong>

                        </div>

                        <div class="d-flex justify-content-between align-items-center gap-3 py-3">

                            <span class="text-secondary small">
                                Status
                            </span>

                            <strong class="text-{{ $statusClass }} small">
                                {{ ucfirst($transaction->status) }}
                            </strong>

                        </div>

                    </div>


                    <hr class="border-secondary my-4">


                    {{-- BALANCE SUMMARY --}}
                    <div class="mb-4">

                        <h6 class="text-white fw-bold mb-3">
                            <i class="bi bi-wallet2 text-primary me-2"></i>
                            Balance Summary
                        </h6>

                        <div class="d-flex justify-content-between align-items-center gap-3 border-bottom border-secondary py-3">

                            <span class="text-secondary small">
                                Previous Balance
                            </span>

                            <strong class="text-white small">
                                ৳{{ number_format((float) $transaction->balance_before, 2) }}
                            </strong>

                        </div>

                        <div class="d-flex justify-content-between align-items-center gap-3 border-bottom border-secondary py-3">

                            <span class="text-secondary small">
                                Transaction Amount
                            </span>

                            <strong class="small {{ $isCredit ? 'text-success' : 'text-danger' }}">
                                {{ $isCredit ? '+' : '-' }}৳{{ number_format((float) $transaction->amount, 2) }}
                            </strong>

                        </div>

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 bg-primary bg-opacity-10 border border-primary border-opacity-25 rounded-3 p-3 mt-3">

                            <span class="text-white small fw-semibold">
                                Balance After Transaction
                            </span>

                            <strong class="text-success fs-5 text-break">
                                ৳{{ number_format((float) $transaction->balance_after, 2) }}
                            </strong>

                        </div>

                    </div>


                    <hr class="border-secondary my-4">


                    {{-- ADDITIONAL INFORMATION --}}
                    <div class="mb-4">

                        <h6 class="text-white fw-bold mb-3">
                            <i class="bi bi-info-circle text-primary me-2"></i>
                            Additional Information
                        </h6>

                        <div class="d-flex justify-content-between align-items-center gap-3 border-bottom border-secondary py-3">

                            <span class="text-secondary small">
                                Tournament ID
                            </span>

                            <strong class="text-white small text-end text-break">
                                {{ $transaction->tournament_id ?? 'N/A' }}
                            </strong>

                        </div>

                        <div class="d-flex justify-content-between align-items-center gap-3 border-bottom border-secondary py-3">

                            <span class="text-secondary small">
                                Payment ID
                            </span>

                            <strong class="text-white small text-end text-break">
                                {{ $transaction->payment_id ?? 'N/A' }}
                            </strong>

                        </div>

                        <div class="d-flex justify-content-between align-items-center gap-3 py-3">

                            <span class="text-secondary small">
                                Reference
                            </span>

                            <strong class="text-white small text-end text-break">
                                {{ $transaction->reference ?? 'N/A' }}
                            </strong>

                        </div>


                        {{-- DESCRIPTION --}}
                        <div class="bg-black bg-opacity-25 border border-secondary rounded-3 p-3 mt-2">

                            <span class="text-secondary small fw-semibold">
                                <i class="bi bi-chat-left-text me-1"></i>
                                Description
                            </span>

                            <p class="text-white small mb-0 mt-2 text-break">
                                {{ $transaction->description ?? 'No description available.' }}
                            </p>

                        </div>

                    </div>


                    {{-- BACK BUTTON --}}
                    <div class="d-grid mt-4">

                        <a href="{{ route('player.wallet.index') }}"
                           class="btn btn-primary fw-semibold py-3 rounded-3">

                            <i class="bi bi-arrow-left me-2"></i>
                            Back to Wallet

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
