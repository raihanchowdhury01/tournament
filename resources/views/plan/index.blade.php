@extends('user.master')

@section('title', 'Subscription Plans')

@section('content')

<div class="container py-5">

    {{-- Page Header --}}
    <div class="text-center mb-5">
        <span class="badge bg-primary px-3 py-2 mb-3">
            PREMIUM MEMBERSHIP
        </span>

        <h2 class="fw-bold">Choose Your Subscription Plan</h2>

        <p class="text-muted">
            Unlock premium features and enjoy more benefits.
        </p>
    </div>

    <div class="row g-4 justify-content-center">

        @forelse ($plans as $plan)

            <div class="col-12 col-md-6 col-lg-4">

                <div class="card h-100 border-0 shadow-sm subscription-card">

                    <div class="card-body p-4 d-flex flex-column">

                        {{-- Plan Badge --}}
                        <span class="badge bg-primary align-self-start mb-3">
                            {{ strtoupper($plan->name) }}
                        </span>

                        {{-- Plan Name --}}
                        <h4 class="fw-bold mb-2">
                            {{ $plan->name }}
                        </h4>

                        {{-- Price --}}
                        <div class="my-3">
                            <span class="fs-1 fw-bold">
                                ৳{{ number_format($plan->price, 2) }}
                            </span>

                            <span class="text-muted">
                                / {{ $plan->duration_months }}
                                {{ $plan->duration_months > 1 ? 'Months' : 'Month' }}
                            </span>
                        </div>

                        {{-- Description --}}
                        @if ($plan->description)
                            <p class="text-muted mb-3">
                                {{ $plan->description }}
                            </p>
                        @endif

                        <hr>

                        {{-- Features --}}
                        <h6 class="fw-bold mb-3">
                            Plan Features
                        </h6>

                        <ul class="list-unstyled mb-4">

                            @foreach (($plan->features ?? []) as $feature)

                                <li class="mb-3">
                                    <i class="bi bi-check-circle-fill text-success me-2"></i>
                                    {{ $feature }}
                                </li>

                            @endforeach

                        </ul>

                        {{-- Subscribe Button --}}
                        <div class="mt-auto">

                            <form action="{{ route('subscription.payment') }}" method="POST">
                                @csrf

                                <input
                                    type="hidden"
                                    name="plan_id"
                                    value="{{ $plan->id }}"
                                >

                                <button type="submit" class="btn btn-primary w-100 py-2">
                                    Subscribe Now
                                    <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            </form>

                        </div>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12 text-center py-5">
                <i class="bi bi-box-seam fs-1 text-muted"></i>

                <h5 class="mt-3">No Subscription Plans Available</h5>

                <p class="text-muted">
                    Please check back later.
                </p>
            </div>

        @endforelse

    </div>

</div>

@endsection