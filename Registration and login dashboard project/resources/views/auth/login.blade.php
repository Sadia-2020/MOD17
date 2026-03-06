<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>
<body>
    <main class="page">
        <section class="card">
            <h1>Login</h1>

            @if (session('success'))
                <p class="alert alert-success">{{ session('success') }}</p>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    <ul class="list">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" required>
                </div>

                <div class="form-group row">
                    <label for="remember">Remember me</label>
                    <input id="remember" type="checkbox" name="remember" value="1">
                </div>

                <button class="btn" type="submit">Login</button>
            </form>

            <p class="link-line">No account? <a href="{{ route('register') }}">Register</a></p>
        </section>
    </main>
</body>
</html>
