<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $buku->judul }} - BOOKGO</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { background:#fff7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .container { max-width: 920px; margin: 40px auto; background: #fff; border-radius: 8px; padding: 24px; box-shadow: 0 4px 18px rgba(0,0,0,0.06);} 
        .row { display:flex; gap: 24px; align-items:flex-start; }
        .cover { width: 200px; flex-shrink:0; }
        .cover img { width:100%; border-radius:8px; }
        .meta { flex:1; }
        h1 { color:#8b6f47; margin-bottom:6px; }
        .sub { color:#7a6a5a; margin-bottom:8px; }
        .rating { color:#f1c40f; font-weight:600; margin-bottom:12px; }
        .details { margin-top:12px; }
        .details table { width:100%; border-collapse:collapse; }
        .details td { padding:6px 8px; vertical-align: top; color:#5b4636; }
        .sinopsis { margin-top:18px; background:#fff; border:1px solid #eee; padding:14px; border-radius:6px; color:#5b4636; }
        .btn-pinjam { background:#8b6f47; color:#fff; padding:10px 18px; border-radius:6px; border:none; cursor:pointer; font-size:14px; }
        .btn-pinjam:disabled { background:#ccc; cursor:not-allowed; }
        @media (max-width: 700px) { .row { flex-direction:column; } .cover { width:130px; } }
    </style>
</head>
<body>

<div style="min-height:100vh; background:#fff7f6; display:flex; align-items:center; justify-content:center; padding:40px 20px;">
    <div class="container" style="max-width:900px; width:100%;">
        <div style="position:relative;">
            <a href="javascript:history.back()" style="position:absolute; left:-10px; top:-10px; display:inline-flex; align-items:center; justify-content:center; width:36px; height:36px; background:transparent; border-radius:50%; color:#8b6f47; text-decoration:none; font-size:18px; box-shadow:none;">
                <i class="fa fa-arrow-left"></i>
            </a>
            <div style="background:#fff; border-radius:8px; padding:22px; box-shadow: 0 6px 24px rgba(0,0,0,0.08);">
                <div style="display:flex; gap:24px; align-items:flex-start;">
                    <div style="flex:0 0 160px;">
                        @if($buku->cover)
                            <img src="{{ asset('storage/' . $buku->cover) }}" alt="cover" style="width:160px; border-radius:6px;">
                        @else
                            <div style="width:160px; height:230px; background:#f3f1ee; display:flex; align-items:center; justify-content:center; color:#a0845c; border-radius:6px;">No Cover</div>
                        @endif
                    </div>

                    <div style="flex:1;">
                        <h2 style="margin:0; color:#8b6f47; font-size:26px;">{{ $buku->judul }}</h2>
                        <div style="margin-top:6px; color:#7a6a5a; font-size:14px;">{{ $buku->kategori ?? 'Fiksi' }} <span id="bookStatus" data-initial="{{ (int) ($buku->stok ?? 0) }}" class="{{ ($buku->stok ?? 0) > 0 ? 'available' : 'unavailable' }}" style="margin-left:8px;">{{ ($buku->stok ?? 0) > 0 ? 'Tersedia' : 'Tidak Tersedia' }}</span></div>

                        @php $avgRating = $buku->getAverageRating(); @endphp
                        <div style="margin-top:10px; color:#f1c40f; font-weight:600;">@if($avgRating) ★★★★★ {{ $avgRating }} @else <span style="color:#ccc; font-size:13px;">Belum ada rating</span> @endif</div>

                        <div style="margin-top:14px; color:#5b4636; font-size:15px;">
                            <table style="width:100%;">
                                <tr><td style="width:130px; padding:4px 0; font-weight:600;">Pengarang</td><td style="padding:4px 0;">: {{ $buku->penulis ?? '-' }}</td></tr>
                                <tr><td style="padding:4px 0; font-weight:600;">Penerbit</td><td style="padding:4px 0;">: {{ $buku->penerbit ?? '-' }}</td></tr>
                                <tr><td style="padding:4px 0; font-weight:600;">Tahun Terbit</td><td style="padding:4px 0;">: {{ $buku->tahun ?? '-' }}</td></tr>
                                <tr><td style="padding:4px 0; font-weight:600;">Jumlah Halaman</td><td style="padding:4px 0;">: {{ $buku->halaman ?? '-' }}</td></tr>
                                <tr><td style="padding:4px 0; font-weight:600;">ISBN</td><td style="padding:4px 0;">: {{ $buku->isbn ?? '-' }}</td></tr>
                            </table>
                        </div>
                    </div>
                </div>

                <div style="margin-top:18px; border-top:1px solid #f0ece8; padding-top:18px;">
                    <div style="background:#fff; border:1px solid #f0ece8; padding:14px; border-radius:6px; color:#5b4636;">
                        <h4 style="margin:0 0 8px 0;">Sinopsis Singkat</h4>
                        <div style="line-height:1.6;">{!! nl2br(e($buku->sinopsi ?? '-')) !!}</div>
                    </div>
                </div>

                @if($reviews && count($reviews) > 0)
                <div style="margin-top:24px; border-top:1px solid #f0ece8; padding-top:18px;">
                    <h3 style="color:#8b6f47; margin-bottom:16px; font-size:18px;">Ulasan Pembaca {{ count($reviews) > 0 ? '(' . count($reviews) . ')' : '' }}</h3>
                    <div style="display:flex; flex-direction:column; gap:16px;">
                        @foreach($reviews as $review)
                        <div style="background:#fef9f3; border:1px solid #f0ece8; padding:14px; border-radius:6px;">
                            <div style="display:flex; justify-content:space-between; align-items:start; margin-bottom:8px;">
                                <div style="flex:1;">
                                    <p style="margin:0; font-weight:600; color:#8b6f47;">{{ $review->user->name ?? 'Anonim' }}</p>
                                    <p style="margin:4px 0 0 0; font-size:12px; color:#999;">{{ $review->updated_at->locale('id')->diffForHumans() }}</p>
                                </div>
                                <div style="color:#f1c40f; font-size:16px;">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $review->rating)
                                            ★
                                        @else
                                            <span style="color:#ddd;">★</span>
                                        @endif
                                    @endfor
                                </div>
                            </div>
                            @if($review->review)
                            <p style="margin:8px 0 0 0; line-height:1.6; color:#5b4636;">{{ $review->review }}</p>
                            @else
                            <p style="margin:8px 0 0 0; font-size:13px; color:#999; font-style:italic;">- Tidak ada ulasan teks -</p>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
                @else
                <div style="margin-top:24px; border-top:1px solid #f0ece8; padding-top:18px;">
                    <p style="color:#999; font-size:14px; text-align:center;">Belum ada ulasan untuk buku ini. Jadilah yang pertama memberikan ulasan!</p>
                </div>
                @endif

                <div style="display:flex; justify-content:flex-end; margin-top:18px;">
                    @if(($buku->stok ?? 0) > 0)
                        <a id="btnPinjam" class="btn-pinjam" href="{{ route('user.book.borrow', $buku->id) }}" style="background:#8b6f47; color:#fff; padding:12px 20px; border-radius:8px; border:none; font-size:15px; text-decoration:none; display:inline-block;">Pinjam Buku</a>
                    @else
                        <button id="btnPinjam" class="btn-pinjam" disabled style="background:#ccc; color:#fff; padding:12px 20px; border-radius:8px; border:none; font-size:15px;">Pinjam Buku</button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .available { color: #2ecc71; }
    .unavailable { color: #999; }
</style>

<script>
    // Poll stock endpoint every 5 seconds and update availability + button
    (function(){
        const statusEl = document.getElementById('bookStatus');
        const btn = document.getElementById('btnPinjam');
        const bookId = '{{ $buku->id }}';
        const url = '{{ route("api.book.stock", "__ID__") }}'.replace('__ID__', bookId);

        function updateFromStock(stok) {
            if (typeof stok === 'undefined' || stok === null) return;
            if (stok > 0) {
                statusEl.textContent = 'Tersedia';
                statusEl.className = 'available';
                btn.disabled = false;
                btn.style.background = '#8b6f47';
                btn.style.cursor = 'pointer';
            } else {
                statusEl.textContent = 'Tidak Tersedia';
                statusEl.className = 'unavailable';
                btn.disabled = true;
                btn.style.background = '#ccc';
                btn.style.cursor = 'not-allowed';
            }
        }

        async function pollStock() {
            try {
                const res = await fetch(url, { method: 'GET', headers: { 'Accept': 'application/json' } });
                if (!res.ok) return;
                const data = await res.json();
                if (data && typeof data.stok !== 'undefined') {
                    updateFromStock(parseInt(data.stok, 10));
                }
            } catch (e) {
                console.error('Error polling stock:', e);
            }
        }

        // Initial update based on server rendered value (in case JS loads later)
        const initialStock = parseInt(document.getElementById('bookStatus').dataset.initial || 0, 10);
        updateFromStock(initialStock);

        // Start polling every 5 seconds
        setInterval(pollStock, 5000);
    })();
</script>

</body>
</html>