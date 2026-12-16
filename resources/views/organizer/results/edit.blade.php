@extends('user.master')

@section('title', 'Edit Match Result')

@section('content')
<div class="container py-4">

    <h3 class="mb-1">Edit Match Result</h3>
    <p class="text-muted">
        {{ $tournament->title }} — Match {{ $match->match_number }}
    </p>

    @include('organizer.results.form')

</div>
@endsection