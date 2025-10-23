@extends('layouts.app') {{-- Atau layout utama Anda --}}

@section('title', 'Halaman Profile')

@section('content')
    <h1>Halaman Profile</h1>

    <img src="{{ asset('images/profile_pic.png') }}" 
        alt="Foto Profil" 
        style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; display: block; margin-bottom: 20px; border: 4px solid #f0f0f0;">
    <p>Username Anda: {{ $username }}</p>
    <p>Umur: {{ $umur }}</p>
    <p>Status Akun: {{ $status }}</p>
    
@endsection