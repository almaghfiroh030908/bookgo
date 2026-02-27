<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Home | BOOKGO</title>

    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { background:#fff7f6; }
    </style>
</head>

<body>

@include('partials.navbar')


<!-- ================= SEARCH ================= -->
<section class="search">

    <form action="{{ route('user.search') }}" method="GET" class="search-box">

        <i class="fa fa-search"></i>

        <input
            type="text"
            name="q"
            placeholder="Cari judul buku, penulis..."
            required
        >

    </form>

</section>


<!-- ================= SUMMARY ================= -->
<section class="summary">

    <h2>Ringkasan Peminjaman</h2>

    <div class="cards">

        <div class="card">
            <i class="fa-solid fa-book"></i>
            <p>1 Sedang Dipinjam</p>
        </div>

        <div class="card">
            <i class="fa-solid fa-circle-check green"></i>
            <p>1 Dikembalikan</p>
        </div>

        <div class="card">
            <i class="fa-solid fa-calendar blue"></i>
            <p>1 Terlambat</p>
        </div>

    </div>

</section>


{{-- ================= DATA DARI DATABASE ================= --}}


<!-- ================= BUKU POPULER ================= -->
<h2 class="title">Buku Populer</h2>

<section class="books">

    @forelse($bukuPopuler as $buku)

        <a href="{{ route('user.book.detail', $buku->id) }}" class="book" style="text-decoration:none; color:inherit;">

            @if($buku->cover)
                <img src="{{ asset('storage/' . $buku->cover) }}" alt="cover">
            @else
                <div style="width: 100%; height: 230px; background: #e9ecef; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #a0845c;">No Cover</div>
            @endif

            <h4 title="{{ $buku->judul }}">{{ $buku->judul }}</h4>
            <small title="{{ $buku->penulis }}">{{ $buku->penulis }}</small>

            @php
                $avgRating = $buku->getAverageRating();
            @endphp
            <div class="rating">
                @if($avgRating)
                    ★★★★★ {{ $avgRating }}
                @else
                    <span style="color: #ccc; font-size: 12px;">Belum ada rating</span>
                @endif
            </div>

        </a>

    @empty
        <p>Tidak ada data buku</p>
    @endforelse

</section>


<!-- ================= REKOMENDASI ================= -->
<h2 class="title">Rekomendasi Untukmu</h2>

<section class="books">

    @forelse($rekomendasi as $buku)

        <a href="{{ route('user.book.detail', $buku->id) }}" class="book" style="text-decoration:none; color:inherit;">

            @if($buku->cover)
                <img src="{{ asset('storage/' . $buku->cover) }}" alt="cover">
            @else
                <div style="width: 100%; height: 230px; background: #e9ecef; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #a0845c;">No Cover</div>
            @endif

            <h4 title="{{ $buku->judul }}">{{ $buku->judul }}</h4>
            <small title="{{ $buku->penulis }}">{{ $buku->penulis }}</small>

            @php
                $avgRating = $buku->getAverageRating();
            @endphp
            <div class="rating">
                @if($avgRating)
                    ★★★★★ {{ $avgRating }}
                @else
                    <span style="color: #ccc; font-size: 12px;">Belum ada rating</span>
                @endif
            </div>

        </a>

    @empty
        <p>Tidak ada data buku</p>
    @endforelse

</section>


<script src="{{ asset('js/home.js') }}"></script>

</body>
</html>
