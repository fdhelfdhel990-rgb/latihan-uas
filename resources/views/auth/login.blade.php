@extends('layouts.app')

@section('title', 'Login - Todo App')

@section('content')
    <h3>Login</h3>
    <form action="{{ route('login') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary">Masuk</button>
        <a href="{{ route('register') }}" style="margin-left: 1rem;">Belum punya akun? Daftar</a>
    </form>
@endsection
