<!DOCTYPE html>
<meta charset="utf-8">
<title>Login</title>
<h1>Login</h1>
@foreach ($errors->all() as $e) <p>{{ $e }}</p> @endforeach
<form method="POST" action="{{ route('login') }}">
    @csrf
    <p>Akun <input name="name" value="{{ old('name') }}"></p>
    <p>Password <input type="password" name="password"></p>
    <button>Masuk</button>
</form>