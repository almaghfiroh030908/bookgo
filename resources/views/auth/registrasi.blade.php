<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi | BOOKGO</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<div class="login-container">
    <div class="login-card">

        <!-- Avatar -->
        <div class="avatar">
            <i class="fa-solid fa-user"></i>
        </div>

        <h2>Selamat Datang Kembali</h2>
        <p>Silakan login untuk melanjutkan.</p>

        @if($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('auth.registrasi') }}" method="POST">
            @csrf

            <!-- Nama -->
            <div class="input-group">
                <label>Nama Lengkap</label>
                <div class="input-icon">
                    <i class="fa-solid fa-user"></i>
                    <input type="text" name="name" placeholder="Masukan Nama Anda" required>
                </div>
            </div>

            <!-- Email -->
            <div class="input-group">
                <label>Email</label>
                <div class="input-icon">
                    <i class="fa-regular fa-envelope"></i>
                    <input type="email" name="email" placeholder="Masukan Email Anda" required>
                </div>
            </div>

            <!-- Password -->
            <div class="input-group">
                <label>Password</label>
                <div class="input-icon">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" name="password" placeholder="Masukan Kata Sandi" required>
                    <i class="fa-regular fa-eye toggle"></i>
                </div>
            </div>

            <!-- Konfirmasi Password -->
            <div class="input-group">
                <label>Konfirmasi Password</label>
                <div class="input-icon">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" name="password_confirmation" placeholder="Ulangi Kata Sandi" required>
                    <i class="fa-regular fa-eye toggle"></i>
                </div>
            </div>

            <button class="btn-submit" class="btn-login">Daftar</button>
        </form>

        <p class="register">
            Sudah punya akun?
            <a href="{{ route('login') }}">Masuk</a>
        </p>

    </div>
</div>

<script>
    const toggles = document.querySelectorAll('.toggle');
    toggles.forEach(toggle => {
        toggle.addEventListener('click', () => {
            const input = toggle.previousElementSibling;
            const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
            input.setAttribute('type', type);
            toggle.classList.toggle('fa-eye-slash');
        });
    });
</script>

</body>
</html>
