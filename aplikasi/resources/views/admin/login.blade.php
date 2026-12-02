@extends('layouts.app')
@section('title', 'Login Admin')
@section('content')
<main class="page narrow">
    <h1 class="ribbon">Login Admin</h1>
    <form class="card" method="POST" action="{{ route('login') }}">
        @csrf
        <label for="password">Kata sandi</label>
        <input type="password" id="password" name="password" required autofocus>
        @error('password') <p class="error">{{ $message }}</p> @enderror
        <button class="btn primary" type="submit">Masuk</button>
    </form>
</main>
@endsection
