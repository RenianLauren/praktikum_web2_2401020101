<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Daftar Akun</title>
</head>
<body>

    <h1>Registrasi Akun</h1>

    <form method="POST" action="{{ route('register.proses') }}">
        @csrf

        <p>
            Nama:
            <input type="text" name="name" value="{{ old('name') }}">
            @error('name')
                <span>{{ $message }}</span>
            @enderror
        </p>

        <p>
            Email:
            <input type="email" name="email" value="{{ old('email') }}">
            @error('email')
                <span>{{ $message }}</span>
            @enderror
        </p>

        <p>
            Password:
            <input type="password" name="password">
            @error('password')
                <span>{{ $message }}</span>
            @enderror
        </p>

        <p>
            Konfirmasi Password:
            <input type="password" name="password_confirmation">
        </p>

        <button type="submit">Daftar</button>
    </form>

    <p>
        Sudah punya akun?
        <a href="{{ route('login') }}">Login di sini</a>
    </p>

</body>
</html>
