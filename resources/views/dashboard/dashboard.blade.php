@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="card">
        <h1 style="margin-top:0">Halo, {{ auth()->user()->name }}!</h1>
        <p>Login berhasil.</p>
        <p>Email: {{ auth()->user()->email }}</p>
    </div>
@endsection