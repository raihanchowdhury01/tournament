@extends('admin.master')

@section('title', 'Create Tournament')

@section('content')
    <div class="container admin-page">
        <a href="{{ route('owner.world') }}" class="btn btn-primary">Back</a>
        <h1>Create New Tournament</h1>
        <p>Add a new Free Fire tournament to the platform.</p>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Please fix the following errors:</strong>

                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('owner.match.create') }}" method="POST">
            @include('admin.tournament.form', [
                'buttonText' => 'Create Tournament',
            ])
        </form>
    </div>
@endsection
