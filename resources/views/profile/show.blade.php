@extends('layouts.app')

@section('title', 'Profil')

@section('content')
    <h1>Profil Saya</h1>

    <table>
        <tr><th>Nama</th><td>{{ auth()->user()->name }}</td></tr>
        <tr><th>Email</th><td>{{ auth()->user()->email }}</td></tr>
        <tr><th>Role</th><td>{{ ucfirst(auth()->user()->role) }}</td></tr>
    </table>

    <h2>Ganti Password</h2>

    <form action="{{ route('profile.password') }}" method="POST" style="max-width: 400px;">
        @csrf
        @method('PUT')

        <label for="password_lama">Password Lama</label>
        <input type="password" name="password_lama" id="password_lama">
        @error('password_lama')
            <div class="error" style="color:#b91c1c; font-size:14px;">{{ $message }}</div>
        @enderror

        <label for="password_baru">Password Baru</label>
        <input type="password" name="password_baru" id="password_baru">
        @error('password_baru')
            <div class="error" style="color:#b91c1c; font-size:14px;">{{ $message }}</div>
        @enderror

        <label for="password_baru_confirmation">Konfirmasi Password Baru</label>
        <input type="password" name="password_baru_confirmation" id="password_baru_confirmation">

        <button type="submit" class="btn" style="margin-top:16px;">Ganti Password</button>
    </form>
@endsection