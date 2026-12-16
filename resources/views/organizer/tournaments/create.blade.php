
@extends('user.master')

@section('title', 'Create Tournament')

@section('content')
<div class="container admin-page">
    <a href="{{ route('admin.page') }}" class="btn btn-primary">Back</a>
    <h1>Create New Tournament</h1>
    <p>Add a new Free Fire tournament to the platform.</p>

    @if ($errors->any())
        <div class="alert-error">
            Please correct the errors in the form.
        </div>
    @endif

    <form action="{{ route('admin.match.create') }}" method="POST">
        @include('organizer.match-maker._form', [
            'buttonText' => 'Create Tournament'
        ])
    </form>
</div>
@endsection
