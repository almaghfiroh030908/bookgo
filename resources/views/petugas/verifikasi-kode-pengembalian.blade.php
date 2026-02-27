<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Kode Pengembalian - BOOKGO</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .back-btn {
            position: fixed;
            top: 20px;
            left: 20px;
            color: #8b6f47;
            font-size: 24px;
            cursor: pointer;
            text-decoration: none;
            z-index: 10;
        }

        .back-btn:hover {
            color: #6b5a3f;
        }

        .container {
            max-width: 700px;
            width: 100%;
            background: white;
            border-radius: 16px;
            padding: 60px 40px;
            box-shadow: 0 8px 32px rgba(139, 111, 71, 0.1);
        }

        .info-text {
            color: #666;
            font-size: 15px;
            line-height: 1.8;
            margin-bottom: 40px;
            text-align: justify;
        }

        h2 {
            color: #8b6f47;
            font-size: 24px;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .input-wrapper {
            margin-bottom: 30px;
        }

        .input-wrapper input {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid #e0d5c8;
            border-radius: 10px;
            font-size: 16px;
            color: #333;
            transition: all 0.3s ease;
        }

        .input-wrapper input:focus {
            outline: none;
            border-color: #8b6f47;
            box-shadow: 0 0 0 3px rgba(139, 111, 71, 0.1);
        }

        .input-wrapper input::placeholder {
            color: #999;
        }

        .submit-note {
            color: #999;
            font-size: 14px;
            margin-bottom: 20px;
            text-align: center;
        }

        .btn-submit {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #8b6f47 0%, #a0845c 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(139, 111, 71, 0.3);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .btn-submit:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .result-section {
            margin-top: 40px;
            padding: 30px;
            background: #faf9f7;
            border-radius: 12px;
            display: none;
        }

        .result-section.show {
            display: block;
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .result-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e0d5c8;
        }

        .result-header.success {
            color: #28a745;
        }

        .result-header.error {
            color: #dc3545;
        }

        .result-header h3 {
            font-size: 18px;
            margin: 0;
        }

        .result-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #e7d9cf;
            font-size: 14px;
        }

        .result-row:last-child {
            border-bottom: none;
        }

        .result-label {
            font-weight: 600;
            color: #8b6f47;
            flex: 0 0 150px;
        }

        .result-value {
            color: #333;
            flex: 1;
            text-align: right;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-badge.ditinjau {
            background: #e3f2fd;
            color: #1976d2;
        }

        .status-badge.setuju {
            background: #e8f5e9;
            color: #388e3c;
        }

        .status-badge.tolak {
            background: #ffebee;
            color: #d32f2f;
        }

        .status-badge.dipinjam {
            background: #fff3e0;
            color: #f57c00;
        }

        .status-badge.terlambat {
            background: #fce4ec;
            color: #c2185b;
        }

        .status-badge.kembali {
            background: #f3e5f5;
            color: #7b1fa2;
        }

        .status-badge.disetujui_pengembalian {
            background: #d1fae5;
            color: #065f46;
        }

        .status-badge.menunggu_pengembalian {
            background: #fef3c7;
            color: #92400e;
        }

        .error-message {
            color: #dc3545;
            text-align: center;
            font-size: 14px;
        }

        .loading {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 2px solid #8b6f47;
            border-top-color: transparent;
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
        }

        .result-actions {
            display: flex;
            gap: 12px;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 2px solid #e0d5c8;
        }

        .btn-konfirmasi {
            flex: 1;
            padding: 12px 20px;
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-konfirmasi:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(40, 167, 69, 0.3);
        }

        .btn-konfirmasi:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .btn-reset {
            flex: 1;
            padding: 12px 20px;
            background: #f0f0f0;
            color: #666;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-reset:hover {
            background: #e0e0e0;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        @media (max-width: 600px) {
            .container {
                padding: 40px 20px;
            }

            h2 {
                font-size: 20px;
            }

            .result-row {
                flex-direction: column;
                align-items: flex-start;
            }

            .result-label {
                flex: 1;
                margin-bottom: 5px;
            }

            .result-value {
                text-align: left;
            }
        }
    </style>
</head>
<body>
    <a href="{{ route('petugas.dashboard') }}" class="back-btn"><i class="fas fa-arrow-left"></i></a>

    <div class="container">
        <p class="info-text">
            Masukkan kode pengembalian yang ditunjukkan oleh user untuk melihat detail buku dan user yang mengembalikan. User dapat menemukan kode di halaman bukti pengembalian ataupun riwayat peminjaman.
        </p>

        <h2>Kode Pengembalian</h2>

        <form id="verifikasiForm">
            <div class="input-wrapper">
                <input 
                    type="text" 
                    id="kodeInput" 
                    placeholder="Masukkan kode pengembalian"
                    autocomplete="off"
                    maxlength="20"
                >
            </div>

            <p class="submit-note">Submit setelah memasukkan kode pengembalian</p>

            <button type="submit" class="btn-submit">Submit</button>
        </form>

        <div id="resultSection" class="result-section">
            <!-- Hasil akan ditampilkan di sini -->
        </div>
    </div>

    <script>
        const form = document.getElementById('verifikasiForm');
        const kodeInput = document.getElementById('kodeInput');
        const resultSection = document.getElementById('resultSection');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const kode = kodeInput.value.trim();

            if (!kode) {
                alert('Masukkan kode pengembalian');
                return;
            }

            const btn = form.querySelector('.btn-submit');
            const originalText = btn.textContent;
            btn.disabled = true;
            btn.innerHTML = '<span class="loading"></span>';

            try {
                const response = await fetch('{{ route("petugas.verifikasi-kode-pengembalian.cek") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    },
                    body: JSON.stringify({ kode }),
                });

                const data = await response.json();

                if (data.success) {
                    displaySuccess(data.data);
                } else {
                    displayError(data.message);
                }
            } catch (error) {
                displayError('Terjadi kesalahan. Silakan coba lagi.');
                console.error(error);
            } finally {
                btn.disabled = false;
                btn.textContent = originalText;
            }
        });

        function displaySuccess(data) {
            resultSection.innerHTML = `
                <div class="result-header success">
                    <i class="fas fa-check-circle"></i>
                    <h3>Data Ditemukan</h3>
                </div>
                <div class="result-row">
                    <span class="result-label">Kode Pengembalian</span>
                    <span class="result-value"><strong>${data.kode}</strong></span>
                </div>
                <div class="result-row">
                    <span class="result-label">Nama Peminjam</span>
                    <span class="result-value">${data.nama_peminjam}</span>
                </div>
                <div class="result-row">
                    <span class="result-label">Email</span>
                    <span class="result-value">${data.email_peminjam}</span>
                </div>
                <div class="result-row">
                    <span class="result-label">Judul Buku</span>
                    <span class="result-value">${data.judul_buku}</span>
                </div>
                <div class="result-row">
                    <span class="result-label">Penulis</span>
                    <span class="result-value">${data.penulis_buku}</span>
                </div>
                <div class="result-row">
                    <span class="result-label">Tanggal Pinjam</span>
                    <span class="result-value">${formatDate(data.tanggal_pinjam)}</span>
                </div>
                <div class="result-row">
                    <span class="result-label">Tanggal Kembali</span>
                    <span class="result-value">${formatDate(data.tanggal_kembali)}</span>
                </div>
                <div class="result-row">
                    <span class="result-label">Status</span>
                    <span class="result-value">
                        <span class="status-badge ${data.status}">${data.status_label}</span>
                    </span>
                </div>
                <div class="result-actions">
                    <button class="btn-konfirmasi" onclick="konfirmasi(${data.id})">Konfirmasi Pengembalian</button>
                    <button class="btn-reset" onclick="resetForm()">Reset</button>
                </div>
            `;
            resultSection.classList.add('show');
        }

        function displayError(message) {
            resultSection.innerHTML = `
                <div class="result-header error">
                    <i class="fas fa-times-circle"></i>
                    <h3>Data Tidak Ditemukan</h3>
                </div>
                <p class="error-message">${message}</p>
            `;
            resultSection.classList.add('show');
        }

        function formatDate(dateString) {
            const date = new Date(dateString + 'T00:00:00');
            return date.toLocaleDateString('id-ID', {
                day: '2-digit',
                month: 'long',
                year: 'numeric'
            });
        }

        async function konfirmasi(id) {
            const btn = event.target;
            btn.disabled = true;
            const originalText = btn.textContent;
            btn.innerHTML = '<span class="loading"></span>';

            try {
                const response = await fetch(`/petugas/verifikasi-kode-pengembalian/${id}/konfirmasi`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    },
                });

                const data = await response.json();

                if (data.success) {
                    alert(data.message);
                    resetForm();
                } else {
                    alert(data.message);
                    btn.disabled = false;
                    btn.textContent = originalText;
                }
            } catch (error) {
                alert('Terjadi kesalahan. Silakan coba lagi.');
                btn.disabled = false;
                btn.textContent = originalText;
                console.error(error);
            }
        }

        function resetForm() {
            kodeInput.value = '';
            kodeInput.focus();
            resultSection.classList.remove('show');
        }

        // Real-time validation
        kodeInput.addEventListener('input', () => {
            kodeInput.value = kodeInput.value.toUpperCase();
        });
    </script>

    <meta name="csrf-token" content="{{ csrf_token() }}">
</body>
</html>
