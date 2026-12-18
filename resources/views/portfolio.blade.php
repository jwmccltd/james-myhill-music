@extends('layouts.main')

@section('title', 'Film Composer Portfolio | James Myhill')

@section('meta_description', 'Explore selected compositions, music credits and audiovisual sync work by James Myhill, composer and film composer creating orchestral, electronic, rock and hybrid music.')

@section('content')

    <div class="container mt-4 mb-4">
        <h1>Portfolio / Selected Compositions</h1>
        <p>Selected compositions, composing credits and screen-focused music by James Myhill, composer and film composer.</p>
    </div>

    @include('layouts.selected-tracks')

    @include('layouts.portfolio')

    @include('layouts.audio-visual-sync-work')

@endsection
