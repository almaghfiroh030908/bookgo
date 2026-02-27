<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Bukti Peminjaman - {{ $p->buku->judul }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: linear-gradient(135deg, #fef5f0 0%, #fef9f3 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            max-width: 550px;
            width: 100%;
            background: #fff;
            border-radius: 16px;
            padding: 60px 40px;
            box-shadow: 0 12px 48px rgba(139, 111, 71, 0.08);
            text-align: center;
        }

        /* Checkmark Icon */
        .success-icon {
            width: 80px;
            height: 80px;
            background: #8b6f47;
            border-radius: 50%;
            margin: 0 auto 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: scaleIn 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }
        .success-icon i {
            color: white;
            font-size: 40px;
        }

        @keyframes scaleIn {
            0% {
                transform: scale(0);
            }
            50% {
                transform: scale(1.1);
            }
            100% {
                transform: scale(1);
            }
        }

        .page-title {
            color: #8b6f47;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .page-subtitle {
            color: #7a6a5a;
            font-size: 14px;
            margin-bottom: 30px;
            font-weight: 500;
        }

        /* Details Box */
        .details-box {
            background: #fff;
            border: 1px solid #f0ede8;
            border-radius: 12px;
            padding: 0;
            margin-bottom: 30px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        .detail-item {
            padding: 16px 20px;
            border-bottom: 1px solid #f5f3f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .detail-item:last-child {
            border-bottom: none;
        }

        .detail-label {
            text-align: left;
            color: #8b6f47;
            font-weight: 600;
            font-size: 14px;
        }

        .detail-value {
            text-align: right;
            color: #5b4636;
            font-size: 14px;
            font-weight: 500;
        }

        /* Kode Peminjaman Section */
        .kode-section {
            background: #8b6f47;
            padding: 24px;
            border-radius: 12px;
            margin-bottom: 30px;
        }

        .kode-label {
            color: rgba(255, 255, 255, 0.8);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
            display: block;
        }

        .kode-value {
            color: white;
            font-size: 32px;
            font-weight: 700;
            font-family: 'Courier New', monospace;
            letter-spacing: 2px;
        }

        /* Button */
        .btn-home {
            background: #8b6f47;
            color: white;
            border: none;
            padding: 12px 48px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }

        .btn-home:hover {
            background: #7a5f3f;
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(139, 111, 71, 0.3);
        }

        .btn-home:active {
            transform: translateY(0);
        }

        /* Button Group */
        .button-group {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .btn-return {
            background: #d97706;
            color: white;
            border: none;
            padding: 12px 36px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }

        .btn-return:hover {
            background: #c66a00;
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(217, 119, 6, 0.3);
        }

        .btn-return:active {
            transform: translateY(0);
        }

        .btn-review {
            background: #7c3aed;
            color: white;
            border: none;
            padding: 12px 36px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }

        .btn-review:hover {
            background: #6d28d9;
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(124, 58, 237, 0.3);
        }

        .btn-review:active {
            transform: translateY(0);
        }

        /* Review Modal */
        .review-modal {
            display: none;
            position: fixed;
            z-index: 1100;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .review-modal-content {
            background: white;
            margin: 5% auto;
            padding: 40px;
            border-radius: 12px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .review-modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            border-bottom: 2px solid #f0ede8;
            padding-bottom: 16px;
        }

        .review-modal-header h2 {
            color: #8b6f47;
            font-size: 22px;
            margin: 0;
        }

        .review-close {
            background: none;
            border: none;
            color: #aaa;
            font-size: 28px;
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .review-close:hover {
            color: #333;
        }

        .review-form-group {
            margin-bottom: 20px;
        }

        .review-form-label {
            display: block;
            color: #8b6f47;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .rating-stars {
            display: flex;
            gap: 8px;
            font-size: 32px;
        }

        .rating-stars .star {
            color: #ddd;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .rating-stars .star:hover,
        .rating-stars .star.active {
            color: #f1c40f;
            transform: scale(1.1);
        }

        .review-textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 14px;
            resize: vertical;
            min-height: 120px;
            box-sizing: border-box;
        }

        .review-textarea:focus {
            outline: none;
            border-color: #8b6f47;
            box-shadow: 0 0 6px rgba(139, 111, 71, 0.2);
        }

        .review-modal-footer {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            margin-top: 24px;
        }

        .btn-cancel-review {
            background: #e5e5e5;
            color: #333;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
            font-weight: 600;
            transition: background 0.2s ease;
        }

        .btn-cancel-review:hover {
            background: #d0d0d0;
        }

        .btn-submit-review {
            background: #8b6f47;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
            font-weight: 600;
            transition: background 0.2s ease;
        }

        .btn-submit-review:hover {
            background: #7a5f3f;
        }

        .review-success-msg {
            color: #2ecc71;
            font-size: 13px;
            margin-top: 6px;
            display: none;
        }

        /* Status Badge */
        .status-badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .status-badge.ditinjau {
            background: #fff3e6;
            color: #b97a2b;
        }

        .status-badge.dipinjam {
            background: #e8f7ee;
            color: #2b7a37;
        }

        .status-badge.setuju {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-badge.menunggu_pengembalian {
            background: #fef3c7;
            color: #92400e;
        }

        .status-badge.disetujui_pengembalian {
            background: #d1fae5;
            color: #065f46;
        }

        .status-badge.tolak {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-badge.kembali {
            background: #f3e8ff;
            color: #6b21a8;
        }

        .status-label {
            display: block;
            color: #8b6f47;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 8px;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .container {
                padding: 40px 20px;
            }
            .page-title {
                font-size: 24px;
            }
            .detail-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }
            .detail-value {
                text-align: left;
            }
            .kode-value {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>

@if(session('success'))
    <div style="position: fixed; top: 20px; right: 20px; background: #10b981; color: white; padding: 16px 24px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); z-index: 1000; animation: slideIn 0.3s ease;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
        </div>
    </div>
    <style>
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
    </style>
@endif

@if(session('error'))
    <div style="position: fixed; top: 20px; right: 20px; background: #ef4444; color: white; padding: 16px 24px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); z-index: 1000; animation: slideIn 0.3s ease;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <i class="fas fa-exclamation-circle"></i>
            <span>{{ session('error') }}</span>
        </div>
    </div>
    <style>
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
    </style>
@endif

<div class="container">
    <!-- Success Icon -->
    <div class="success-icon">
        <i class="fas fa-check"></i>
    </div>

    <!-- Title -->
    <h1 class="page-title">
        @if($p->status === 'menunggu_pengembalian' || $p->status === 'disetujui_pengembalian')
            Pengembalian Berhasil Diajukan
        @else
            Peminjaman Berhasil Diajukan
        @endif
    </h1>

    <!-- Subtitle -->
    <p class="page-subtitle">
        @if($p->status === 'menunggu_pengembalian' || $p->status === 'disetujui_pengembalian')
            Tunjukan kode pengembalian ini kepada petugas perpustakaan
        @else
            Tunjukan kode peminjaman ini kepada petugas perpustakaan
        @endif
    </p>

    <!-- Details Box -->
    <div class="details-box">
        <div class="detail-item">
            <span class="detail-label">Nama Peminjam</span>
            <span class="detail-value">{{ auth()->user()->name }}</span>
        </div>
        <div class="detail-item">
            <span class="detail-label">Judul Buku</span>
            <span class="detail-value">{{ $p->buku->judul }}</span>
        </div>
        <div class="detail-item">
            <span class="detail-label">Tanggal Peminjaman</span>
            <span class="detail-value">{{ $p->tanggal_pinjam ? \Carbon\Carbon::parse($p->tanggal_pinjam)->locale('id')->format('d F Y') : '-' }}</span>
        </div>
        <div class="detail-item">
            <span class="detail-label">Tanggal Pengembalian</span>
            <span class="detail-value">{{ $p->tanggal_kembali ? \Carbon\Carbon::parse($p->tanggal_kembali)->locale('id')->format('d F Y') : '-' }}</span>
        </div>
        <div class="detail-item">
            <span class="detail-label">Status</span>
            <span id="statusEl" class="status-badge {{ $p->status }}">
                @if($p->status === 'ditinjau')
                    Menunggu di konfirmasi
                @elseif($p->status === 'setuju')
                    Disetujui
                @elseif($p->status === 'tolak')
                    Ditolak
                @elseif($p->status === 'dipinjam')
                    Sedang Dipinjam
                @elseif($p->status === 'menunggu_pengembalian')
                    Menunggu Persetujuan Pengembalian
                @elseif($p->status === 'disetujui_pengembalian')
                    Pengembalian Disetujui
                @elseif($p->status === 'kembali')
                    Dikembalikan
                @else
                    {{ ucfirst($p->status) }}
                @endif
            </span>
        </div>
    </div>

    <!-- Kode Section (Peminjaman atau Pengembalian) -->
    @if($p->status !== 'menunggu_pengembalian')
    <div class="kode-section">
        <span class="kode-label" id="kodeLabelEl">
            @if($p->status === 'disetujui_pengembalian')
                Kode Pengembalian
            @else
                Kode Peminjaman
            @endif
        </span>
        <div class="kode-value" id="kodeEl">{{ $p->kode_peminjaman ?? '---' }}</div>
    </div>
    @endif

    <!-- Button -->
    <div class="button-group">
        @if($p->status === 'dipinjam')
            <form method="POST" action="{{ route('user.peminjaman.return', $p->id) }}" style="display: inline;">
                @csrf
                <button type="submit" class="btn-return">Ajukan Pengembalian</button>
            </form>
        @elseif($p->status === 'menunggu_pengembalian')
            <p style="color: #92400e; font-size: 14px; margin-bottom: 16px; font-weight: 500;">⏳ Menunggu persetujuan pengembalian dari admin atau petugas...</p>
        @elseif($p->status === 'disetujui_pengembalian')
            <p style="color: #065f46; font-size: 14px; margin-bottom: 16px; font-weight: 500;">✓ Pengembalian Anda telah disetujui. Tunjukan kode pengembalian kepada petugas.</p>
        @elseif($p->status === 'kembali')
            @if(!$p->rating)
                <a href="{{ route('user.peminjaman.review', $p->id) }}" class="btn-review">
                    <i class="fas fa-star"></i> Ulaskan Buku
                </a>
            @else
                <p style="color: #065f46; font-size: 14px; margin-bottom: 16px; font-weight: 500;">✓ Terima kasih telah memberikan ulasan!</p>
            @endif
        @endif
        <a href="{{ route('user.home') }}" class="btn-home">Kembali ke Home</a>
    </div>
</div>


<script>
    (function(){
        const statusEl = document.getElementById('statusEl');
        const kodeEl = document.getElementById('kodeEl');
        const kodeLabelEl = document.getElementById('kodeLabelEl');
        const buttonGroup = document.querySelector('.button-group');
        const apiUrl = '{{ route("api.peminjaman.status", "__ID__") }}'.replace('__ID__', '{{ $p->id }}');
        let currentStatus = '{{ $p->status }}';

        function updateKodeSection(status) {
            const kodeSection = document.querySelector('.kode-section');
            if (status === 'menunggu_pengembalian') {
                // Hide kode section
                if (kodeSection) kodeSection.style.display = 'none';
            } else {
                // Show kode section
                if (!kodeSection) {
                    const newSection = document.createElement('div');
                    newSection.className = 'kode-section';
                    newSection.innerHTML = `<span class="kode-label" id="kodeLabelEl">Kode Peminjaman</span><div class="kode-value" id="kodeEl">---</div>`;
                    document.querySelector('.button-group').parentElement.insertBefore(newSection, document.querySelector('.button-group'));
                } else {
                    kodeSection.style.display = 'block';
                }
                // Update label if disetujui_pengembalian
                if (status === 'disetujui_pengembalian') {
                    const label = document.querySelector('.kode-label');
                    if (label) label.textContent = 'Kode Pengembalian';
                }
            }
        }

        function updateButtonGroup(status) {
            // Clear button group except btn-home
            const form = buttonGroup.querySelector('form');
            const waitMsg = buttonGroup.querySelector('p');
            if (form) {
                form.remove();
            }
            if (waitMsg) {
                waitMsg.remove();
            }

            // Add return button if status is dipinjam
            if (status === 'dipinjam') {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("user.peminjaman.return", $p->id) }}';
                form.style.display = 'inline';
                form.innerHTML = '@csrf' + '<button type="submit" class="btn-return">Ajukan Pengembalian</button>';
                buttonGroup.insertBefore(form, buttonGroup.querySelector('.btn-home'));
            } else if (status === 'menunggu_pengembalian') {
                const p = document.createElement('p');
                p.style.color = '#92400e';
                p.style.fontSize = '14px';
                p.style.marginBottom = '16px';
                p.style.fontWeight = '500';
                p.textContent = '⏳ Menunggu persetujuan pengembalian dari admin atau petugas...';
                buttonGroup.insertBefore(p, buttonGroup.querySelector('.btn-home'));
            } else if (status === 'disetujui_pengembalian') {
                const p = document.createElement('p');
                p.style.color = '#065f46';
                p.style.fontSize = '14px';
                p.style.marginBottom = '16px';
                p.style.fontWeight = '500';
                p.textContent = '✓ Pengembalian Anda telah disetujui. Tunjukan kode pengembalian kepada petugas.';
                buttonGroup.insertBefore(p, buttonGroup.querySelector('.btn-home'));
            }
        }

        async function poll(){
            try{
                const res = await fetch(apiUrl, { headers: { 'Accept':'application/json' } });
                if (!res.ok) return;
                const data = await res.json();
                const s = data.status;
                
                // Update status badge
                statusEl.className = 'status-badge ' + s;
                if (s === 'ditinjau') {
                    statusEl.textContent = 'Menunggu di konfirmasi';
                } else if (s === 'setuju') {
                    statusEl.textContent = 'Disetujui';
                } else if (s === 'tolak') {
                    statusEl.textContent = 'Ditolak';
                } else if (s === 'dipinjam') {
                    statusEl.textContent = 'Sedang Dipinjam';
                } else if (s === 'menunggu_pengembalian') {
                    statusEl.textContent = 'Menunggu Persetujuan Pengembalian';
                } else if (s === 'disetujui_pengembalian') {
                    statusEl.textContent = 'Pengembalian Disetujui';
                } else if (s === 'kembali') {
                    statusEl.textContent = 'Dikembalikan';
                } else {
                    statusEl.textContent = s.charAt(0).toUpperCase() + s.slice(1);
                }
                
                // Update kode if available
                if (data.kode_peminjaman) {
                    kodeEl.textContent = data.kode_peminjaman;
                } else {
                    kodeEl.textContent = '---';
                }

                // Update button group and kode section if status changed
                if (s !== currentStatus) {
                    currentStatus = s;
                    updateButtonGroup(s);
                    updateKodeSection(s);
        // initial poll
        poll();
        // poll every 5 seconds
        setInterval(poll, 5000);
    })();

    // No review modal functionality - review handled on separate page
</script>



</body>
</html>