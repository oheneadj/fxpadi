@extends('layouts.guest')

@section('content')
    <div class="min-h-screen flex items-center justify-center p-4">
        @yield('auth-content')
    </div>
@endsection