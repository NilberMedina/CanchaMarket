@extends('layouts.app')

@section('content')
    @guest
        @include('homes.guest')
    @else
        @if (auth()->user()->isAdmin())
            @include('homes.admin')
        @elseif (auth()->user()->isOwner())
            @include('homes.owner')
        @else
            @include('homes.user')
        @endif
    @endguest
@endsection
