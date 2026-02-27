<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | BOOKGO</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<div class="login-container">
    <div class="login-card">

        <div class="avatar">
            <i class="fa-solid fa-user"></i>
        </div>

        <h2>Selamat Datang Kembali</h2>
        <p>Silakan login untuk melanjutkan.</p>

        @if($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST">
            @csrf

            <div class="input-group">
                <label>Email</label>
                <div class="input-icon">
                    <i class="fa-regular fa-envelope"></i>
                    <input type="email" name="email" placeholder="Masukan Email Anda" required>
                </div>
            </div>

            <div class="input-group">
                <label>Password</label>
                <div class="input-icon">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" name="password" placeholder="Masukan Password Anda" required>
                    <i class="fa-regular fa-eye toggle"></i>
                </div>
            </div>

            <div class="options">
                <label>
                    <input type="checkbox"> Ingat saya
                </label>
                <a href="#">Lupa kata sandi?</a>
            </div>

            <button type="submit" class="btn-submit">Login</button>
        </form>

        <p class="register">
            Belum punya akun?
            <a href="{{ route('auth.registrasi') }}">Daftar</a>
        </p>
    </div>
</div>

<script>
    const toggle = document.querySelector('.toggle');
    const password = document.querySelector('input[type="password"]');

    toggle.addEventListener('click', () => {
        const type = password.type === 'password' ? 'text' : 'password';
        password.type = type;
        toggle.classList.toggle('fa-eye-slash');
    });
</script>

</body>
</html>
