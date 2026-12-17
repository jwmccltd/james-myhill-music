@extends('layouts.main')

@section('title', 'Portfolio / Selected Compositions')

@section('content')

    <div class="container mt-4 mb-4">
        <h1>Portfolio / Selected Compositions</h1>
    </div>

    @include('layouts.selected-tracks')

    @include('layouts.portfolio')

    @include('layouts.audio-visual-sync-work')

@endsection
