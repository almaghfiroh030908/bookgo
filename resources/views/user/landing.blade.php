<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>BOOKGO | Perpustakaan Digital</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body>

@include('partials.navbar')

<!-- HERO SECTION -->
<section class="hero">
    <div class="hero-text">
        <h1>Selamat Datang di<br>Perpustakaan Digital BOOKGO!</h1>
        <p>
            Platform digital yang menyediakan berbagai koleksi
            buku dari berbagai genre untuk mendukung kegiatan belajar dan membaca.
        </p>
        <!-- Mulai Sekarang → ke halaman login sesuai permintaan -->
        <a href="{{ url('login') }}" class="btn-primary">Mulai Sekarang</a>
    </div>

    <div class="hero-image">
        <img src="{{ asset('assets/logo landing.png') }}" alt="Perpustakaan Digital">
    </div>
</section>

<!-- auto redirect ke login setelah tampil beberapa detik -->
<script>
    setTimeout(() => {
        window.location.href = "{{ url('login') }}";
    }, 1500); // 1.5 detik
</script>

<!-- BEST SELLER -->
<section class="best-seller">
    <h2 class="section-title">Buku Best Seller</h2>

    <div class="book-list">
        <div class="book-card">
            <span class="badge">BEST SELLER</span>
            <img src="{{ asset('assets/buku anon.jpeg') }}">
            <p>Anonymous Crush<br></p>
        </div>

        <div class="book-card">
            <span class="badge">BEST SELLER</span>
            <img src="{{ asset('assets/laut bercerita.jpeg') }}">
            <p>Laut Bercerita</p>
        </div>

        <div class="book-card">
            <span class="badge">BEST SELLER</span>
            <img src="{{ asset('assets/cantik itu luka.jpeg') }}">
            <p>Cantik Itu Luka</p>
        </div>

        <div class="book-card">
            <span class="badge">BEST SELLER</span>
            <img src="{{ asset('assets/Surat untuk jenaka.jpeg') }}">
            <p>Surat untuk jenaka</p>
        </div>

        <div class="book-card">
            <span class="badge">BEST SELLER</span>
            <img src="{{ asset('assets/Risol Marvel.jpeg') }}">
            <p>Risol Mas Marvel</p>
        </div>

        <div class="book-card">
            <span class="badge">BEST SELLER</span>
            <img src="{{ asset('assets/poetry in our heads.jpeg') }}">
            <p>Poetry in our heads</p>
        </div>
    </div>
</section>

</body>
</html>