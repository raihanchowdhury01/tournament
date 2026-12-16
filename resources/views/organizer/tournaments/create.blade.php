@extends('user.master')

@section('title', 'Create Tournament')

@section('content')

    <div class="container admin-page py-4">

        {{-- HEADER --}}
        <div class="d-flex flex-column flex-md-row
        justify-content-between align-items-md-center gap-3 mb-4">

            <div>
                <h1 class="fw-bold mb-1">Create New Tournament</h1>

                <p class="text-muted mb-0">
                    Add a new Free Fire tournament to the platform.
                </p>
            </div>

            <a href="{{ route('admin.page') }}" class="btn btn-outline-secondary">

                <i class="bi bi-arrow-left me-1"></i>
                Back

            </a>

        </div>

        {{-- VALIDATION ERROR --}}
        @if ($errors->any())

            <div class="alert alert-danger border-0 rounded-3">

                <div class="fw-bold mb-2">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    Please correct the errors in the form.
                </div>

                <ul class="mb-0 ps-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>

        @endif

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="alert alert-success border-0 rounded-3">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        {{-- CREATE FORM --}}
        <form action="{{ route('admin.match.create') }}" method="POST" id="tournamentForm">

            @include('organizer.match-maker._form', [
                'buttonText' => 'Create Tournament',
            ])

        </form>

    </div>

@endsection


{{-- JAVASCRIPT --}}
@push('scripts')
    
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Detect Create or Update Page
    const isEdit = @json($isEdit ?? false);

    // Prize Fields
    const fields = [
        'prize_pool',
        'winner_prize',
        'second_prize',
        'third_prize',
        'per_kill_prize',
        'max_slots'
    ];

    // Get input value in cents
    const getValue = (id) => {

        const element = document.getElementById(id);

        return Math.round(
            (parseFloat(element?.value) || 0) * 100
        );

    };

    // Format currency
    const formatMoney = (cents) => {

        return '৳' + (cents / 100).toFixed(2);

    };

    // Calculate Prize Distribution
    function calculatePrize() {

        const pool = getValue('prize_pool');

        const winner = getValue('winner_prize');

        const second = getValue('second_prize');

        const third = getValue('third_prize');

        const perKill = getValue('per_kill_prize');

        const slots = Math.max(
            0,
            parseInt(document.getElementById('max_slots')?.value) || 0
        );

        /*
        |--------------------------------------------------------------------------
        | Prize Calculation
        |--------------------------------------------------------------------------
        */

        // Maximum Kill Prize Reserve
        const killReserve = perKill * slots;

        // Total Prize Distribution
        const total = winner + second + third + killReserve;

        // Remaining Prize Pool
        const remaining = pool - total;

        /*
        |--------------------------------------------------------------------------
        | Update Summary
        |--------------------------------------------------------------------------
        */

        document.getElementById('summary_pool').textContent =
            formatMoney(pool);

        document.getElementById('summary_winner').textContent =
            formatMoney(winner);

        document.getElementById('summary_second').textContent =
            formatMoney(second);

        document.getElementById('summary_third').textContent =
            formatMoney(third);

        document.getElementById('summary_kill').textContent =
            formatMoney(killReserve);

        document.getElementById('summary_total').textContent =
            formatMoney(total);

        document.getElementById('summary_remaining').textContent =
            formatMoney(remaining);

        /*
        |--------------------------------------------------------------------------
        | Warning & Success Elements
        |--------------------------------------------------------------------------
        */

        const warning = document.getElementById('prize_warning');

        const success = document.getElementById('prize_success');

        const remainingElement =
            document.getElementById('summary_remaining');

        const submitButton =
            document.getElementById('submitTournament');

        /*
        |--------------------------------------------------------------------------
        | Exact Prize Pool Validation
        |--------------------------------------------------------------------------
        */

        const invalid = total !== pool;

        if (total > pool) {

            warning.innerText =
                'Prize distribution exceeds the total prize pool by ' +
                formatMoney(total - pool) + '.';

            warning.classList.remove('d-none');

            success.classList.add('d-none');

        } else if (total < pool) {

            warning.innerText =
                'Please distribute the remaining ' +
                formatMoney(remaining) +
                ' to match the total prize pool.';

            warning.classList.remove('d-none');

            success.classList.add('d-none');

        } else {

            warning.classList.add('d-none');

            success.innerText =
                'Prize distribution successfully matches the total prize pool!';

            success.classList.remove('d-none');

        }

        /*
        |--------------------------------------------------------------------------
        | Remaining Amount Color
        |--------------------------------------------------------------------------
        */

        remainingElement.classList.toggle(
            'text-danger',
            invalid
        );

        remainingElement.classList.toggle(
            'text-success',
            !invalid
        );

        /*
        |--------------------------------------------------------------------------
        | Submit Button Control
        |--------------------------------------------------------------------------
        |
        | Create: Disable submit if distribution is not equal.
        | Update: Do not disable submit because existing prize data
        |         is already saved and cannot be changed.
        |
        */

        if (submitButton && !isEdit) {

            submitButton.disabled = invalid;

        }

    }

    /*
    |--------------------------------------------------------------------------
    | Input Event Listeners
    |--------------------------------------------------------------------------
    */

    fields.forEach(function (id) {

        const field = document.getElementById(id);

        if (field && !field.readOnly) {

            field.addEventListener('input', calculatePrize);

        }

    });

    /*
    |--------------------------------------------------------------------------
    | Initial Calculation
    |--------------------------------------------------------------------------
    */

    calculatePrize();

});
</script>

@endpush
