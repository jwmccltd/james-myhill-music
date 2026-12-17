@extends('layouts.main')

@section('content')

    <div class="d-none d-lg-block">
        @include('layouts.slides')
    </div>
    <div class="d-lg-none">
        @include('layouts.static-top')
    </div>
    @include('layouts.release')

@endsection