@extends('layouts.main')

@section('title', 'James Myhill | Composer & Film Composer')

@section('meta_description', 'James Myhill is a composer and film composer creating orchestral, electronic, rock and hybrid music for screen and media. Explore selected compositions and music credits.')

@section('content')

    <div class="d-none d-lg-block">
        @include('layouts.slides')
    </div>
    <div class="d-lg-none">
        @include('layouts.static-top')
    </div>
    @include('layouts.release')

@endsection