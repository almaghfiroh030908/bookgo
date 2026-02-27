<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Ulasan Buku - BOOKGO</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #fef5f0 0%, #fef9f3 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #8b6f47;
            text-decoration: none;
            margin-bottom: 24px;
            font-size: 14px;
            font-weight: 600;
            transition: color 0.2s;
        }

        .back-btn:hover {
            color: #6b5a3f;
        }

        .card {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 14px;
            padding: 36px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        }

        .header {
            margin-bottom: 30px;
        }

        h1 {
            color: #8b6f47;
            font-size: 28px;
            margin-bottom: 8px;
        }

        .sub {
            color: #666;
            font-size: 14px;
        }

        .book-section {
            background: #fafaf8;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 28px;
            display: flex;
            gap: 20px;
            align-items: flex-start;
        }

        .book-cover {
            flex-shrink: 0;
        }

        .book-cover img,
        .book-cover .placeholder {
            width: 100px;
            height: 140px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid #e0d5c8;
            display: block;
        }

        .book-cover .placeholder {
            background: #e9e4dd;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
            font-size: 12px;
        }

        .book-info {
            flex: 1;
        }

        .book-title {
            font-size: 18px;
            font-weight: 700;
            color: #333;
            margin-bottom: 6px;
        }

        .book-author {
            font-size: 14px;
            color: #8b6f47;
            margin-bottom: 8px;
        }

        .book-date {
            font-size: 13px;
            color: #999;
        }

        .form-section {
            margin-top: 28px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .rating-container {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .stars {
            display: flex;
            gap: 8px;
        }

        .star {
            font-size: 32px;
            color: #ddd;
            cursor: pointer;
            transition: all 0.2s;
        }

        .star:hover {
            color: #f39c12;
            transform: scale(1.15);
        }

        .star.selected {
            color: #f39c12;
        }

        .rating-text {
            font-weight: 700;
            color: #8b6f47;
            font-size: 16px;
            min-width: 40px;
        }

        textarea {
            width: 100%;
            min-height: 140px;
            padding: 14px;
            border: 2px solid #efe6db;
            border-radius: 8px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 14px;
            color: #333;
            resize: vertical;
            transition: all 0.3s;
        }

        textarea:focus {
            outline: none;
            border-color: #8b6f47;
            box-shadow: 0 0 0 3px rgba(139, 111, 71, 0.1);
        }

        textarea::placeholder {
            color: #bbb;
        }

        .opsional {
            font-size: 12px;
            color: #999;
            margin-left: 4px;
        }

        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 28px;
        }

        .btn {
            flex: 1;
            padding: 14px 20px;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #8b6f47 0%, #a0845c 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(139, 111, 71, 0.3);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-primary:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .btn-secondary {
            background: #f0f0f0;
            color: #555;
        }

        .btn-secondary:hover {
            background: #e5e5e5;
            transform: translateY(-2px);
        }

        .btn-secondary:active {
            transform: translateY(0);
        }

        .msg {
            padding: 16px;
            border-radius: 8px;
            margin-top: 16px;
            font-size: 14px;
            display: none;
        }

        .msg.show {
            display: block;
            animation: slideDown 0.3s ease;
        }

        .msg.success {
            background: #e8f5e9;
            color: #1b5e20;
            border-left: 4px solid #4caf50;
        }

        .msg.error {
            background: #ffebee;
            color: #b71c1c;
            border-left: 4px solid #f44336;
        }

        .msg.info {
            background: #fff3e0;
            color: #e65100;
            border-left: 4px solid #ff9800;
        }

        .msg i {
            margin-right: 10px;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .status-msg {
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 24px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .status-msg.info {
            background: #fff3e0;
            color: #e65100;
            border-left: 4px solid #ff9800;
        }

        .status-msg.success {
            background: #e8f5e9;
            color: #1b5e20;
            border-left: 4px solid #4caf50;
        }

        @media (max-width: 600px) {
            .card {
                padding: 24px;
            }

            h1 {
                font-size: 24px;
            }

            .book-section {
                flex-direction: column;
                gap: 16px;
            }

            .book-cover img,
            .book-cover .placeholder {
                width: 80px;
                height: 110px;
            }

            .button-group {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <a href="{{ route('user.peminjaman.bukti', $p->id) }}" class="back-btn">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>

    <div class="card">
        <div class="header">
            <h1>Ulasan Buku</h1>
            <p class="sub">Bagikan pengalaman Anda membaca buku ini dengan rating dan ulasan singkat</p>
        </div>

        <!-- Book Info Section -->
        <div class="book-section">
            <div class="book-cover">
                @if($p->buku->cover)
                    <img src="{{ asset('storage/' . $p->buku->cover) }}" alt="{{ $p->buku->judul }}">
                @else
                    <div class="placeholder">Tidak ada cover</div>
                @endif
            </div>
            <div class="book-info">
                <div class="book-title">{{ $p->buku->judul }}</div>
                <div class="book-author">{{ $p->buku->penulis ?? 'Penulis tidak tersedia' }}</div>
                <div class="book-date">
                    <i class="fas fa-calendar-alt" style="margin-right: 6px; color: #8b6f47;"></i>
                    Tanggal pinjam: {{ $p->tanggal_pinjam ? \Carbon\Carbon::parse($p->tanggal_pinjam)->locale('id')->format('d F Y') : '-' }}
                </div>
            </div>
        </div>

        <!-- Status Messages -->
        @if($p->status !== 'kembali')
            <div class="status-msg info">
                <i class="fas fa-info-circle"></i>
                <span>Buku belum dikembalikan — Anda hanya dapat memberi ulasan setelah pengembalian dikonfirmasi.</span>
            </div>
        @elseif($p->rating)
            <div class="status-msg success">
                <i class="fas fa-check-circle"></i>
                <div>
                    <strong>Terima kasih atas ulasan Anda!</strong><br>
                    Rating: <strong>{{ $p->rating }} / 5 ⭐</strong><br>
                    Ulasan: {{ $p->review ?? '(Tidak ada ulasan tertulis)' }}
                </div>
            </div>
        @else
            <!-- Review Form -->
            <div class="form-section">
                <div class="form-group">
                    <label>Rating <span style="color: #d32f2f;">*</span></label>
                    <div class="rating-container">
                        <div class="stars" id="stars">
                            <i class="fa-regular fa-star star" data-value="1"></i>
                            <i class="fa-regular fa-star star" data-value="2"></i>
                            <i class="fa-regular fa-star star" data-value="3"></i>
                            <i class="fa-regular fa-star star" data-value="4"></i>
                            <i class="fa-regular fa-star star" data-value="5"></i>
                        </div>
                        <span class="rating-text" id="ratingValue">0</span>
                    </div>
                </div>

                <div class="form-group">
                    <label>Ulasan <span class="opsional">(opsional, maksimal 1000 karakter)</span></label>
                    <textarea id="reviewText" placeholder="Tulis pengalamanmu membaca buku ini. Apa yang kamu suka? Apakah ada yang kurang? Apakah akan kamu rekomendasikan ke orang lain?"></textarea>
                </div>

                <div id="feedback" class="msg"></div>

                <div class="button-group">
                    <button id="submitBtn" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Kirim Ulasan
                    </button>
                    <a href="{{ route('user.peminjaman.bukti', $p->id) }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </div>
        @endif
    </div>

<script>
    const stars = document.querySelectorAll('.star');
    const ratingValue = document.getElementById('ratingValue');
    const reviewText = document.getElementById('reviewText');
    const submitBtn = document.getElementById('submitBtn');
    const feedback = document.getElementById('feedback');
    let rating = 0;

    stars.forEach(s => {
        s.addEventListener('click', () => {
            rating = Number(s.getAttribute('data-value'));
            updateStars();
        });
        
        s.addEventListener('mouseover', (e) => {
            const hoverValue = Number(e.target.getAttribute('data-value'));
            stars.forEach(star => {
                const starValue = Number(star.getAttribute('data-value'));
                if (starValue <= hoverValue) {
                    star.classList.add('selected');
                } else {
                    star.classList.remove('selected');
                }
            });
        });
    });

    document.getElementById('stars').addEventListener('mouseleave', updateStars);

    function updateStars() {
        stars.forEach(s => {
            const v = Number(s.getAttribute('data-value'));
            if (v <= rating) {
                s.classList.add('selected');
                s.classList.remove('fa-regular');
                s.classList.add('fa-solid');
            } else {
                s.classList.remove('selected');
                s.classList.remove('fa-solid');
                s.classList.add('fa-regular');
            }
        });
        ratingValue.textContent = rating;
    }

    if (submitBtn) {
        submitBtn.addEventListener('click', async () => {
            feedback.classList.remove('show', 'success', 'error');
            
            if (rating < 1) {
                showFeedback('<i class="fas fa-warning"></i> Pilih rating minimal 1 bintang', 'error');
                return;
            }

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';

            try {
                const resp = await fetch(`{{ route('user.peminjaman.submit-review', $p->id) }}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ rating, review: reviewText.value })
                });

                const data = await resp.json();
                if (resp.ok) {
                    showFeedback('<i class="fas fa-check-circle"></i> ' + (data.message || 'Ulasan berhasil disimpan!'), 'success');
                    setTimeout(() => {
                        location.href = `{{ route('user.peminjaman.bukti', $p->id) }}`;
                    }, 1500);
                } else {
                    showFeedback('<i class="fas fa-exclamation-circle"></i> ' + (data.message || 'Terjadi kesalahan'), 'error');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Kirim Ulasan';
                }
            } catch (err) {
                showFeedback('<i class="fas fa-exclamation-circle"></i> Terjadi kesalahan jaringan', 'error');
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Kirim Ulasan';
                console.error(err);
            }
        });
    }

    function showFeedback(msg, type) {
        feedback.innerHTML = msg;
        feedback.className = 'msg ' + type + ' show';
        feedback.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }
</script>
</body>
</html>
