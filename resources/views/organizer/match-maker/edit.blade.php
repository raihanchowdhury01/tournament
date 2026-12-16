@extends('user.master')

@section('title', 'Edit Tournament')

@section('content')
    <div class="container admin-page">
        <h1>Edit Tournament</h1>

        @if ($errors->any())
            <div class="alert-error">
                Please correct the errors in the form.
            </div>
        @endif

        <form action="{{ route('admin.update', [
            'account_id' => $tournament->account_id,
        ]) }}" method="POST">

            @csrf
            @method('PUT')

            @include('organizer.match-maker._form', [
                'tournament' => $tournament,
                'buttonText' => 'Update Tournament',
            ])

        </form>
    </div>
@endsection
