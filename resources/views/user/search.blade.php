<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Search | BOOKGO</title>

<link rel="stylesheet" href="{{ asset('css/search.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>
<body>

<header class="navbar">

    <a href="{{ route('user.home') }}" class="back">
        <i class="fa fa-arrow-left"></i>
    </a>

    <form class="search-box" action="{{ route('user.search') }}" method="GET">

        <i class="fa fa-search"></i>

        <input
            type="text"
            name="q"
            value="{{ $keyword ?? '' }}"
            placeholder="Cari judul buku, penulis..."
            autofocus
        >

    </form>

</header>

<h3 class="title">
    Hasil pencarian "{{ $keyword }}"
</h3>

<section class="books">

@if($books->count())

@foreach($books as $book)

<div class="book">

    @if($book->cover)
        <img src="{{ asset('storage/'.$book->cover) }}" alt="cover">
    @else
        <div style="width: 100%; height: 230px; background: #e9ecef; border-radius: 6px; display: flex; align-items: center; justify-content: center; color: #a0845c;">No Cover</div>
    @endif

    <h4 title="{{ $book->judul }}">{{ $book->judul }}</h4>
    <small title="{{ $book->penulis }}">{{ $book->penulis }}</small>

    @php
        $avgRating = $book->getAverageRating();
    @endphp
    <div style="color: #f7b500; font-size: 13px; margin-top: 8px;">
        @if($avgRating)
            ★★★★★ {{ $avgRating }}
        @else
            <span style="color: #ccc;">Belum ada rating</span>
        @endif
    </div>

</div>

@endforeach

@else

<p class="empty">Buku tidak ditemukan.</p>

@endif

</section>

</body>
</html>
