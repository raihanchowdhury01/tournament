@extends('user.master')

@section('content')
    <div class="container py-5">
        <a href="{{ url()->previous() }}" class="btn btn-primary rounded">
            Back
        </a>

        {{-- Tournament Header --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">

                <div class="d-flex justify-content-between flex-wrap gap-3">

                    <div>
                        <span class="badge bg-primary mb-2">
                            {{ strtoupper($match->game) }}
                        </span>

                        <h2 class="fw-bold">
                            {{ $match->title }}
                        </h2>

                        <p class="text-muted mb-0">
                            {{ $match->description }}
                        </p>
                    </div>

                    <div>
                        <span class="badge bg-success fs-6">
                            {{ ucfirst($match->status) }}
                        </span>
                    </div>

                </div>

            </div>
        </div>


        {{-- Tournament Statistics --}}
        <div class="row g-3 mb-4">

            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <small class="text-muted">Entry Fee</small>
                        <h4 class="fw-bold mt-2">
                            ৳{{ number_format($match->entry_fee, 2) }}
                        </h4>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <small class="text-muted">Prize Pool</small>
                        <h4 class="fw-bold text-success mt-2">
                            ৳{{ number_format($match->prize_pool, 2) }}
                        </h4>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <small class="text-muted">Total Slots</small>
                        <h4 class="fw-bold mt-2">
                            {{ $match->max_slots }}
                        </h4>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <small class="text-muted">Filled Slots</small>
                        <h4 class="fw-bold mt-2">
                            {{ $match->filled_slots }}
                        </h4>
                    </div>
                </div>
            </div>

        </div>


        {{-- Tournament Information --}}
        <div class="row g-4">

            <div class="col-lg-7">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body p-4">

                        <h4 class="fw-bold mb-4">
                            Tournament Information
                        </h4>

                        <div class="row g-4">

                            <div class="col-sm-6">
                                <small class="text-muted">Game</small>
                                <h6>{{ $match->game }}</h6>
                            </div>

                            <div class="col-sm-6">
                                <small class="text-muted">Mode</small>
                                <h6>{{ $match->mode }}</h6>
                            </div>

                            <div class="col-sm-6">
                                <small class="text-muted">Map</small>
                                <h6>{{ $match->map }}</h6>
                            </div>

                            <div class="col-sm-6">
                                <small class="text-muted">Start Date</small>
                                <h6>
                                    {{ $match->start_at ? \Carbon\Carbon::parse($match->start_at)->format('d M Y, h:i A') : 'Not scheduled' }}
                                </h6>
                            </div>

                            <div class="col-sm-6">
                                <small class="text-muted">Registration Deadline</small>
                                <h6>
                                    {{ $match->registration_deadline
                                        ? \Carbon\Carbon::parse($match->registration_deadline)->format('d M Y, h:i A')
                                        : 'Not specified' }}
                                </h6>
                            </div>

                        </div>

                    </div>

                </div>

            </div>


            {{-- Registration Information --}}
            <div class="col-lg-5">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body p-4">

                        <h4 class="fw-bold mb-4">
                            Registration Information
                        </h4>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between">
                                <span>Available Slots</span>

                                <strong>
                                    {{ max(0, $match->max_slots - $match->filled_slots) }}
                                </strong>
                            </div>

                            @php
                                $percentage =
                                    $match->max_slots > 0
                                        ? min(100, ($match->filled_slots / $match->max_slots) * 100)
                                        : 0;
                            @endphp

                            <div class="progress mt-2" style="height: 10px;">
                                <div class="progress-bar bg-success" style="width: {{ $percentage }}%">
                                </div>
                            </div>

                            <small class="text-muted">
                                {{ round($percentage) }}% Slots Filled
                            </small>
                        </div>


                        <hr>

                        <div class="mb-3">
                            <small class="text-muted">Check-in Opens</small>
                            <h6>
                                {{ $match->check_in_opens_at
                                    ? \Carbon\Carbon::parse($match->check_in_opens_at)->format('d M Y, h:i A')
                                    : 'Not specified' }}
                            </h6>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted">Check-in Closes</small>
                            <h6>
                                {{ $match->check_in_closes_at
                                    ? \Carbon\Carbon::parse($match->check_in_closes_at)->format('d M Y, h:i A')
                                    : 'Not specified' }}
                            </h6>
                        </div>

                    </div>

                </div>

            </div>


            {{-- Tournament Rules --}}
            <div class="col-12">

                <div class="card border-0 shadow-sm">

                    <div class="card-body p-4">

                        <h4 class="fw-bold mb-3">
                            Tournament Rules
                        </h4>

                        <div>
                            {!! nl2br(e($match->rules ?? 'No rules provided.')) !!}
                        </div>

                    </div>

                </div>
                <form action="{{ route('bkash.payment.create') }}" method="POST">
                    @csrf

                    <input type="hidden" name="tournament_id" value="{{ $match->id }}">

                    <button type="submit" class="btn btn-primary w-100 py-2">
                        Register Now
                        <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                </form>

            </div>

        </div>

    </div>
@endsection
