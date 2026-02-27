<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Koleksi - BOOKGO</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background:#fff7f6; color:#6b3f25; }
        .container { max-width:1100px; margin:30px auto; padding:0 20px; }
        .header { padding:30px 0; }
        h1 { font-size:34px; margin-bottom:6px; }
        .subtitle { color:#9b7a5d; margin-bottom:18px; }
        .filters { display:flex; gap:12px; align-items:center; margin-bottom:20px; }
        .btn-filter { background:#8b6f47; color:white; border:none; padding:10px 18px; border-radius:8px; cursor:pointer; }
        .btn-filter.inactive { background:#f0e6de; color:#8b6f47; }
        .search { margin-left:auto; }
        .search input { padding:10px 12px; border-radius:8px; border:1px solid #e7d9cf; }
        .grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(150px,1fr)); gap:26px; margin-top:20px; }
        .card { background:#fffefb; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.06); padding:14px; text-align:left; }
        .cover { height:130px; border-radius:6px; background:#f6f1e9; display:flex; align-items:center; justify-content:center; margin-bottom:12px; }
        .title { font-weight:600; color:#603a20; margin-bottom:6px; font-size:14px; line-height:1.3; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; min-height:36px; }
        .author { color:#8b6f47; font-size:13px; margin-bottom:6px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .rating { color:#f7b500; font-size:13px; }
        @media (max-width:600px){ .grid{grid-template-columns:repeat(2,1fr);} }
    </style>
</head>
<body>
    @include('partials.navbar')

    <div class="container">
        <div class="header">
            <h1>Buku Koleksi</h1>
            <div class="subtitle">Jelajahi koleksi buku mulai dari Novel, Puisi serta Pelajaran.</div>
        </div>

        <form method="GET" action="{{ route('user.koleksi') }}">
            <div class="filters">
                <div>
                    <button type="submit" name="kategori" value="" class="btn-filter {{ request('kategori')=='' ? '' : 'inactive' }}">Semua</button>
                    @foreach($categories as $cat)
                        <button type="submit" name="kategori" value="{{ $cat }}" class="btn-filter {{ request('kategori')==$cat ? '' : 'inactive' }}">{{ $cat }}</button>
                    @endforeach
                </div>

                <div class="search">
                    <input type="text" name="q" placeholder="Cari Judul, penulis....." value="{{ request('q') }}">
                </div>
            </div>
        </form>

        <div class="grid">
            @forelse($books as $book)
                <a href="{{ route('user.book.detail', $book->id) }}" class="card" style="text-decoration:none; color:inherit; display:block;">
                    <div class="cover">
                        @if($book->cover)
                            <img src="{{ asset('storage/' . $book->cover) }}" alt="cover" style="height:100%; object-fit:cover; border-radius:6px;">
                        @else
                            <div style="color:#a0845c;">No Cover</div>
                        @endif
                    </div>
                    <div class="title" title="{{ $book->judul }}">{{ $book->judul }}</div>
                    <div class="author" title="{{ $book->penulis }}">{{ $book->penulis }}</div>
                    @php
                        $avgRating = $book->getAverageRating();
                    @endphp
                    <div class="rating">
                        @if($avgRating)
                            ★ ★ ★ ★ ★ &nbsp; <span style="color:#9b7a5d; font-weight:600;">{{ $avgRating }}</span>
                        @else
                            <span style="color:#ccc; font-size:12px;">Belum ada rating</span>
                        @endif
                    </div>
                </a>
            @empty
                <div>Tidak ada buku ditemukan.</div>
            @endforelse
        </div>
    </div>
</body>
</html>
