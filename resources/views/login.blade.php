@extends('layouts.app')

@section('title', 'Login - Perpustakaan')

@section('content')
    <h2>Login Pengguna</h2>
    
    <form action="{{ route('login.handle') }}" method="POST">
        @csrf 
        
        <div>
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
        </div>
        <br>
        <div>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
        </div>
        <br>
        <button type="submit">Login</button>
    </form>
@endsection