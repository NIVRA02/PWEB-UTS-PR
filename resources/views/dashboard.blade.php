@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @if(isset($username))
        <h2>Selamat datang, {{ $username }}!</h2>
    @else
        <h2>Selamat datang, Tamu!</h2>
    @endif
    
<img src="{{ asset('images/meme welcome.jpg') }}" ...>
@endsection