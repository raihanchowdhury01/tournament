@extends('user.master')

@section('title', 'Organizer Activation')

@section('content')

    <div class="container py-5">

        <div class="row justify-content-center">

            <div class="col-md-6">

                <div class="card shadow border-0">

                    <div class="card-body p-4">

                        <h4 class="mb-2">Activate Organizer Account</h4>

                        <p class="text-muted mb-4">
                            Enter your successful bKash transaction ID
                            to activate your Organizer subscription.
                        </p>

                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('organizer.application.store') }}">

                            @csrf

                            <div class="mb-3">

                                <label class="form-label">
                                    bKash Transaction ID
                                </label>

                                <input type="text" name="transaction_id"
                                    class="form-control @error('transaction_id') is-invalid @enderror"
                                    value="{{ old('transaction_id') }}" placeholder="Enter bKash Transaction ID" required>

                                @error('transaction_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                Verify & Activate
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection
