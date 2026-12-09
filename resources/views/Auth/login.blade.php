@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="card" style="max-width: 380px; margin: 0 auto;">
        <h1 style="margin-top:0">Login</h1>

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <label>
                <input type="checkbox" name="remember"> Ingat saya
            </label>
            <br>

            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror

            <button type="submit" class="btn">Masuk</button>
        </form>
    </div>
@endsection