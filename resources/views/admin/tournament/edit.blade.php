@extends('user.master')

@section('title', 'Edit Tournament')

@section('content')
    <div class="container admin-page">
        <h1>Edit Tournament</h1>

        @include('components.return-massage-show')

        <form action="{{ route('owner.update', $tournament->account_id) }}" method="POST">
            @method('PUT')

            @include('admin.tournament.form', [
                'tournament' => $tournament,
                'buttonText' => 'Update Tournament',
            ])
        </form>
    </div>
@endsection
