
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Praktikum</title>
</head>
<body>

    <h1>Login Praktikum</h1>

    {{-- Pesan berhasil logout --}}
    @if (session('status'))
        <p style="color: green;">
            {{ session('status') }}
        </p>
    @endif

    {{-- Form Login --}}
    <form method="POST" action="{{ route('login.proses') }}">
        @csrf

        <p>
            Email
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
            >
        </p>

        <p>
            Kata sandi
            <input
                type="password"
                name="password"
            >
        </p>

        @error('email')
            <p style="color: red;">
                {{ $message }}
            </p>
        @enderror

        <button type="submit">Masuk</button>
    </form>

</body>
</html>
