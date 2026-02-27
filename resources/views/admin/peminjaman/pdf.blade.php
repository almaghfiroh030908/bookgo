<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Peminjaman Buku - BOOKGO</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: white;
            padding: 20px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #8b6f47;
            padding-bottom: 20px;
        }

        .header h1 {
            color: #8b6f47;
            font-size: 28px;
            margin-bottom: 5px;
        }

        .header p {
            color: #666;
            font-size: 14px;
        }

        .meta-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            font-size: 13px;
            color: #666;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        thead {
            background-color: #f0e6d2;
        }

        th {
            padding: 12px;
            text-align: left;
            color: #8b6f47;
            font-weight: 600;
            border: 1px solid #ddd;
            font-size: 13px;
        }

        td {
            padding: 10px 12px;
            border: 1px solid #e0d5c8;
            font-size: 13px;
        }

        tr:nth-child(even) {
            background-color: #fef9f3;
        }

        tr:hover {
            background-color: #f5ead5;
        }

        .status-dipinjam {
            background-color: #ffc107;
            color: #333;
            padding: 4px 8px;
            border-radius: 3px;
            font-weight: 600;
            font-size: 11px;
            display: inline-block;
        }

        .status-terlambat {
            background-color: #dc3545;
            color: white;
            padding: 4px 8px;
            border-radius: 3px;
            font-weight: 600;
            font-size: 11px;
            display: inline-block;
        }

        .status-kembali {
            background-color: #28a745;
            color: white;
            padding: 4px 8px;
            border-radius: 3px;
            font-weight: 600;
            font-size: 11px;
            display: inline-block;
        }

        .footer {
            margin-top: 40px;
            text-align: right;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #666;
            font-size: 12px;
        }

        @media print {
            body {
                padding: 0;
                background: white;
            }

            .header {
                border-bottom: 2px solid #8b6f47;
            }

            table {
                page-break-inside: avoid;
            }

            tr {
                page-break-inside: avoid;
            }

            .no-print {
                display: none;
            }
        }

        .print-btn {
            padding: 10px 20px;
            background: #8b6f47;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .print-btn:hover {
            background: #a0845c;
        }
    </style>
</head>
<body>
    <button class="print-btn no-print" onclick="window.print()">🖨️ Cetak / Simpan sebagai PDF</button>

    <div class="header">
        <h1>📋 Laporan Peminjaman Buku</h1>
        <p>BOOKGO - Sistem Manajemen Perpustakaan</p>
    </div>

    <div class="meta-info">
        <div>
            <strong>Total Data:</strong> {{ count($peminjamans) }} peminjaman
        </div>
        <div>
            <strong>Tanggal Laporan:</strong> {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Peminjam</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($peminjamans as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->user->name ?? 'N/A' }}</td>
                    <td>{{ $item->buku->judul ?? 'N/A' }}</td>
                    <td>{{ $item->tanggal_pinjam ? \Carbon\Carbon::parse($item->tanggal_pinjam)->translatedFormat('d F Y') : '-' }}</td>
                    <td>{{ $item->tanggal_kembali ? \Carbon\Carbon::parse($item->tanggal_kembali)->translatedFormat('d F Y') : '-' }}</td>
                    <td>
                        @if($item->status === 'dipinjam')
                            <span class="status-dipinjam">Dipinjam</span>
                        @elseif($item->status === 'terlambat')
                            <span class="status-terlambat">Terlambat</span>
                        @elseif($item->status === 'kembali')
                            <span class="status-kembali">Kembali</span>
                        @else
                            <span>{{ $item->status }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; color: #999;">Tidak ada data peminjaman</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Laporan ini dibuat secara otomatis oleh sistem BOOKGO</p>
        <p>© 2026 PT. BOOKGO - Hak Cipta Dilindungi</p>
    </div>
</body>
</html>
