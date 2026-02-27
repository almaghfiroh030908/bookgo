<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjam Buku - {{ $buku->judul }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body{background:#fff7f6;font-family:Segoe UI, Tahoma, Geneva, Verdana, sans-serif}
        .wrap{max-width:760px;margin:40px auto;padding:24px;background:#fff;border-radius:10px;box-shadow:0 8px 28px rgba(0,0,0,0.06)}
        .head{display:flex;align-items:center;gap:18px}
        .cover{width:92px}
        .cover img{width:92px;border-radius:6px}
        h2{color:#8b6f47;margin:0}
        .meta{color:#5b4636}
        form{margin-top:18px}
        .row{display:flex;gap:12px}
        label{display:block;margin-bottom:6px;color:#7a6a5a}
        input[type=date],select{width:100%;padding:10px;border:1px solid #eee;border-radius:6px}
        /* Hide native calendar picker so only single custom icon appears */
        input[type="date"] {
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
        }
        input[type="date"]::-webkit-calendar-picker-indicator {
            display: none;
            -webkit-appearance: none;
        }
        .actions{display:flex;justify-content:space-between;align-items:center;margin-top:18px}
        .btn{background:#8b6f47;color:#fff;padding:10px 18px;border-radius:8px;border:none;cursor:pointer}
        .btn.cancel{background:#ddd;color:#444}
        .note{font-size:13px;color:#7a6a5a}
    </style>
</head>
<body>

<div style="text-align:center; margin-top:18px; color:#8b6f47; font-size:20px;">Formulir Peminjaman</div>

<div class="wrap" style="margin-top:18px;">
    <a href="javascript:history.back()" style="position:relative; left:10px; top:8px; color:#8b6f47; text-decoration:none; font-size:18px;"><i class="fa fa-arrow-left"></i></a>
    <div style="display:flex; gap:18px; align-items:flex-start;">
        <div style="width:140px;">
            @if($buku->cover)
                <img src="{{ asset('storage/' . $buku->cover) }}" alt="cover" style="width:140px; border-radius:6px;">
            @else
                <div style="width:140px;height:200px;background:#f3f1ee;border-radius:6px;display:flex;align-items:center;justify-content:center;color:#a0845c">No Cover</div>
            @endif
        </div>

        <div style="flex:1; background:#fff; padding:18px; border-radius:8px; box-shadow:0 6px 20px rgba(0,0,0,0.04);">
            <h3 style="margin:0; color:#8b6f47;">{{ $buku->judul }}</h3>
            <div style="color:#7a6a5a; margin-top:6px">{{ $buku->kategori ?? 'Fiksi' }} • <span style="color:#f1c40f; font-weight:600;">★★★★★ {{ $buku->getAverageRating() ?? '4.9' }}</span></div>

            <div style="margin-top:12px; color:#5b4636">
                <table style="width:100%;">
                    <tr><td style="width:130px; font-weight:600;">Pengarang</td><td>: {{ $buku->penulis ?? '-' }}</td></tr>
                    <tr><td style="font-weight:600;">Penerbit</td><td>: {{ $buku->penerbit ?? '-' }}</td></tr>
                    <tr><td style="font-weight:600;">Tahun Terbit</td><td>: {{ $buku->tahun ?? '-' }}</td></tr>
                    <tr><td style="font-weight:600;">Jumlah Halaman</td><td>: {{ $buku->halaman ?? '-' }}</td></tr>
                    <tr><td style="font-weight:600;">ISBN</td><td>: {{ $buku->isbn ?? '-' }}</td></tr>
                </table>
            </div>

            <form action="{{ route('user.book.borrow.store', $buku->id) }}" method="POST" style="margin-top:14px">
                @csrf
                <div style="margin-bottom:12px; max-width:420px;">
                    <input type="text" name="nama_peminjam" placeholder="Nama peminjam..." value="{{ auth()->user()->name ?? '' }}" style="width:60%; max-width:420px; padding:12px; border-radius:8px; border:1px solid #f0e9e3; background:#fbf6f2; color:#5b4636;" required>
                </div>

                <div style="display:flex; gap:12px;">
                    <div style="flex:1">
                        <label style="display:block; font-weight:600; color:#7a6a5a; margin-bottom:6px">Tanggal Peminjaman</label>
                        <div style="display:flex; align-items:center; justify-content:space-between; padding:12px; border-radius:8px; background:#fbf6f2; border:1px solid #f0e9e3; color:#5b4636;">
                            <input id="tanggal_pinjam" type="date" name="tanggal_pinjam" value="{{ date('Y-m-d') }}" style="border:none; background:transparent; color:#5b4636;" required>
                            <i class="fa fa-calendar" style="color:#8b6f47"></i>
                        </div>
                    </div>

                    <div style="flex:1">
                        <label style="display:block; font-weight:600; color:#7a6a5a; margin-bottom:6px">Tanggal Pengembalian</label>
                        <div style="display:flex; align-items:center; justify-content:space-between; padding:12px; border-radius:8px; background:#fbf6f2; border:1px solid #f0e9e3; color:#5b4636;">
                            <input id="tanggal_kembali" type="date" name="tanggal_kembali" value="{{ date('Y-m-d', strtotime('+5 days')) }}" style="border:none; background:transparent; color:#5b4636;" required>
                            <i class="fa fa-calendar" style="color:#8b6f47"></i>
                        </div>
                    </div>
                </div>

                <div id="pickupInfo" style="margin-top:12px; background:#fff7ef; border-left:4px solid #8b6f47; padding:10px 12px; border-radius:6px; color:#5b4636; font-size:13px">
                    <i class="fa fa-hourglass-half" style="margin-right:8px; color:#8b6f47"></i>
                    Batas waktu pengambilan buku sampai tanggal <span id="pickupDate">{{ date('d F Y', strtotime('+1 days')) }}</span> pukul 12.00 AM, Lewat batas waktu maka buku tidak bisa diambil.
                </div>

                <div style="margin-top:12px; display:flex; align-items:center; gap:8px;">
                    <input type="checkbox" id="agree" name="agree" value="1"> 
                    <label for="agree" style="color:#7a6a5a; font-size:14px">Saya bersedia membayar denda sebesar Rp5.000 jika mengembalikan buku melewati batas waktu pengembalian yang telah ditentukan.</label>
                </div>

                <div style="display:flex; justify-content:flex-end; margin-top:16px;">
                    <button type="submit" class="btn" style="background:#8b6f47; padding:12px 20px; border-radius:8px;">Ajukan Peminjaman</button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
<script>
    (function(){
        const pinjam = document.getElementById('tanggal_pinjam');
        const kembali = document.getElementById('tanggal_kembali');
        const pickupDateEl = document.getElementById('pickupDate');

        function toInputDate(d){
            const yyyy = d.getFullYear();
            const mm = String(d.getMonth()+1).padStart(2,'0');
            const dd = String(d.getDate()).padStart(2,'0');
            return `${yyyy}-${mm}-${dd}`;
        }

        function formatDisplayDate(d){
            return d.toLocaleDateString('id-ID', { day:'2-digit', month:'long', year:'numeric' });
        }

        // initialize to today and +5 days (ensures consistent on JS-enabled clients)
        const today = new Date();
        pinjam.value = toInputDate(today);
        const ret = new Date(today);
        ret.setDate(ret.getDate() + 5);
        kembali.value = toInputDate(ret);

        // initial pickup date = tomorrow
        const pickup = new Date(today);
        pickup.setDate(pickup.getDate() + 1);
        if (pickupDateEl) pickupDateEl.textContent = formatDisplayDate(pickup);

        let manualKembali = false;
        kembali.addEventListener('change', function(){ manualKembali = true; });

        pinjam.addEventListener('change', function(){
            const p = new Date(pinjam.value + 'T00:00:00');
            if (isNaN(p)) return;
            const pickupNext = new Date(p);
            pickupNext.setDate(pickupNext.getDate() + 1);
            if (pickupDateEl) pickupDateEl.textContent = formatDisplayDate(pickupNext);

            if (!manualKembali) {
                const r = new Date(p);
                r.setDate(r.getDate() + 5);
                kembali.value = toInputDate(r);
            }
        });
    })();
</script>