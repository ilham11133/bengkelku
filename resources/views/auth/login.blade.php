<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - BengkelKu</title>
</head>
<body>
    <h2>Login BengkelKu</h2>
    @if ($errors->any())
        <div style="color:red;">{{ $errors->first() }}</div>
    @endif
    <form method="POST" action="{{ route('login.post') }}">
        @csrf
        <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit">Masuk</button>
    </form>
    <a href="{{ route('register') }}">Daftar Customer</a>
</body>
</html>