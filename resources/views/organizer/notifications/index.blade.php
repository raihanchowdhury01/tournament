@extends('user.master')

@section('title', 'Notification Center')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold">
                <i class="bi bi-bell-fill text-primary"></i>
                Notification Center
            </h2>

            <p class="text-muted">
                Manage and send tournament notifications.
            </p>
        </div>

        <span class="badge bg-success">
            {{ auth()->user()->userType === 'owner' ? 'OWNER' : 'ADMIN' }}
        </span>

    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white py-3">

                    <h5 class="mb-0 fw-bold">
                        Create New Notification
                    </h5>

                </div>

                <div class="card-body">

                    <form
                        action="{{ route('admin.notifications.send') }}"
                        method="POST">

                        @csrf

                        <div class="mb-3">

                            <label class="form-label">
                                Notification Title
                            </label>

                            <input
                                type="text"
                                name="title"
                                class="form-control"
                                maxlength="100"
                                required
                                placeholder="Tournament Update">

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Notification Message
                            </label>

                            <textarea
                                name="message"
                                class="form-control"
                                rows="4"
                                maxlength="500"
                                required
                                placeholder="Write your notification..."></textarea>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Recipient
                            </label>

                            <select
                                name="target"
                                class="form-select"
                                required>

                                <option value="all_players">
                                    {{ auth()->user()->userType === 'owner'
                                        ? 'All Players'
                                        : 'My Organizer Players' }}
                                </option>

                            </select>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Notification Redirect URL
                            </label>

                            <input
                                type="text"
                                name="url"
                                class="form-control"
                                placeholder="/player/dashboard">

                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary w-100">

                            <i class="bi bi-send-fill"></i>
                            Send Notification

                        </button>

                    </form>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="card border-0 shadow-sm">

                <div class="card-body">

                    <h5 class="fw-bold">
                        Notification Guidelines
                    </h5>

                    <ul class="small text-muted">

                        <li class="mb-2">
                            Use a short and clear title.
                        </li>

                        <li class="mb-2">
                            Keep messages relevant to tournaments.
                        </li>

                        <li class="mb-2">
                            Avoid sending unnecessary notifications.
                        </li>

                        <li class="mb-2">
                            Notification delivery depends on
                            device subscription and connectivity.
                        </li>

                    </ul>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
