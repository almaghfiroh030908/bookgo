<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Saya - BOOKGO</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background:#fff7f6; color:#6b3f25; }
        .container { max-width:1100px; margin:30px auto; padding:0 20px; }
        .card { background:#fff; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.06); padding:18px; }
        .content-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:10px; }
        h2 { margin:0; color:#6b3f25; }
        .table-wrapper { margin-top:8px; overflow:hidden; }
        table { width:100%; border-collapse:collapse; }
        thead th { background:#f3e6cf; color:#6b3f25; padding:14px; text-align:left; border-bottom:2px solid #e0cbb2; }
        tbody td { padding:18px 14px; border-bottom:1px solid #e7d9cf; vertical-align:middle; }
        tbody tr:nth-child(odd) td { background:#fffdfb; }
        .status { font-weight:600; color:#6b3f25; }
        .btn-action { background:#7a4b2b; color:white; padding:8px 14px; border-radius:8px; border:none; cursor:pointer; text-decoration:none; }
        .btn-action:active{ transform:translateY(1px); }
        @media (max-width:720px){ thead{display:none;} table, tbody, tr, td{display:block; width:100%;} td{padding:12px 8px;} tr{margin-bottom:12px; background:#fff;} td::before{ content:attr(data-label); display:block; font-weight:700; color:#8b6f47; margin-bottom:6px; }}
    </style>
</head>
<body>
    @include('partials.navbar')

    <div class="container">
        <div class="card">
            <div class="content-header">
                <h2>Riwayat Saya</h2>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Judul Buku</th>
                            <th>Tanggal pinjam</th>
                            <th>Tanggal kembali</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($peminjamans as $p)
                            <tr>
                                <td data-label="Judul Buku">{{ $p->buku?->judul ?? '—' }}</td>
                                <td data-label="Tanggal pinjam">{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d-m-Y') }}</td>
                                <td data-label="Tanggal kembali">{{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d-m-Y') }}</td>
                                <td data-label="Status">
                                    <span class="status">
                                        @if($p->status === 'ditinjau')
                                            Menunggu
                                        @elseif($p->status === 'setuju')
                                            Disetujui
                                        @elseif($p->status === 'tolak')
                                            Ditolak
                                        @elseif($p->status === 'dipinjam')
                                            Dipinjam
                                        @elseif($p->status === 'terlambat')
                                            Terlambat
                                        @elseif($p->status === 'kembali')
                                            Dikembalikan
                                        @else
                                            {{ ucfirst($p->status) }}
                                        @endif
                                    </span>
                                </td>
                                <td data-label="Aksi">
                                    @if($p->status !== 'tolak')
                                        <a href="{{ route('user.peminjaman.bukti', $p->id) }}" class="btn-action">Lihat Bukti</a>
                                    @else
                                        <span style="color:#999; font-size:12px;">Ditolak</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center; padding:30px 14px; color:#9b7a5d;">Belum ada riwayat peminjaman.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
