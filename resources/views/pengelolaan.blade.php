@extends('layouts.app')

@section('title', 'Pengelolaan Buku')

@section('content')
    <h2>Data Master Buku</h2>

    
    <table border="1" style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr>
                <th style="padding: 8px;">ID</th>
                <th style="padding: 8px;">Judul Buku</th>
                <th style="padding: 8px;">Penulis</th>
                <th style="padding: 8px;">Tahun Terbit</th>
            </tr>
        </thead>
        <tbody>
            @foreach($daftar_buku as $buku)
                <tr>
                    <td style="padding: 8px;">{{ $buku['id'] }}</td>
                    <td style="padding: 8px;">{{ $buku['judul'] }}</td>
                    <td style="padding: 8px;">{{ $buku['penulis'] }}</td>
                    <td style="padding: 8px;">{{ $buku['tahun'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection