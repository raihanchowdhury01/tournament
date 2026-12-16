@extends('user.master')

@section('title', 'Add Match Result')

@section('content')
<div class="container py-4">

    <h3 class="mb-1">Add Match Result</h3>
    <p class="text-muted">
        {{ $tournament->title }}
    </p>

    @include('organizer.results.form')

</div>
@endsection