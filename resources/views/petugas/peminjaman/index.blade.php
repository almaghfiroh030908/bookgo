<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Peminjaman - BOOKGO</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            display: flex;
            height: 100vh;
        }

        .sidebar {
            width: 263px;
            background-color: #8b6f47;
            color: white;
            padding: 20px 0;
            overflow-y: auto;
        }

        .logo {
            padding: 0 20px 30px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 24px;
            font-weight: bold;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 10px;
        }

        .menu-item {
            padding: 15px 20px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: background-color 0.3s;
            margin: 5px 10px;
            border-radius: 8px;
            text-decoration: none;
            color: white;
        }

        .menu-item:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .menu-item.active {
            background-color: rgba(255, 255, 255, 0.9);
            color: #8b6f47;
            font-weight: 600;
        }

        .menu-icon {
            font-size: 20px;
            width: 24px;
            text-align: center;
        }

        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .header {
            background-color: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e0e0e0;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .header h1 {
            color: #8b6f47;
            font-size: 28px;
        }

        .profile-icon {
            width: 40px;
            height: 40px;
            background-color: #8b6f47;
            border-radius: 50%;
            cursor: pointer;
        }

        .content {
            flex: 1;
            padding: 30px 40px;
            overflow-y: auto;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .section-title {
            color: #8b6f47;
            font-size: 18px;
            font-weight: 600;
        }

        .btn-pdf {
            background-color: #6b5a41;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .btn-pdf:hover {
            background-color: #5a4a31;
        }

        .table-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table thead {
            background-color: #e6d4b8;
        }

        .table th {
            padding: 15px;
            text-align: left;
            color: #8b6f47;
            font-weight: 600;
            border: 1px solid #d4c4a8;
        }

        .table td {
            padding: 15px;
            border: 1px solid #d4c4a8;
            color: #333;
        }

        .table tbody tr {
            border-bottom: 1px solid #d4c4a8;
        }

        .table tbody tr:hover {
            background-color: #fafaf8;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
            text-align: center;
            min-width: 80px;
        }

        .status-dipinjam {
            background-color: #ffb74d;
            color: white;
        }

        .status-terlambat {
            background-color: #f44336;
            color: white;
        }

        .status-kembali {
            background-color: #4caf50;
            color: white;
        }

        .btn-ubah-status {
            background-color: #8b6f47;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-ubah-status:hover {
            background-color: #7d6238;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.4);
        }

        .modal-content {
            background-color: #fff;
            margin: 15% auto;
            padding: 30px;
            border: 1px solid #888;
            border-radius: 10px;
            width: 400px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            color: #8b6f47;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-size: 13px;
            font-weight: 600;
        }

        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 13px;
        }

        .modal-footer {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 20px;
        }

        .btn-submit {
            background-color: #8b6f47;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-submit:hover {
            background-color: #7d6238;
        }

        .btn-cancel {
            background-color: #ddd;
            color: #333;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-cancel:hover {
            background-color: #ccc;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover {
            color: black;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo"><i class="fas fa-book"></i> BOOKGO</div>
        
        <a href="{{ route('petugas.dashboard') }}" class="menu-item">
            <span class="menu-icon"><i class="fas fa-home"></i></span>
            <span>Dashboard</span>
        </a>
        
        <a href="{{ route('petugas.buku.index') }}" class="menu-item">
            <span class="menu-icon"><i class="fas fa-book"></i></span>
            <span>Buku</span>
        </a>
        
        <a href="{{ route('petugas.peminjaman.index') }}" class="menu-item active">
            <span class="menu-icon"><i class="fas fa-clipboard-list"></i></span>
            <span>Peminjaman</span>
        </a>
        
        <a href="{{ route('petugas.pengembalian.index') }}" class="menu-item">
            <span class="menu-icon"><i class="fas fa-undo"></i></span>
            <span>Pengembalian</span>
        </a>
        
        <a href="{{ route('petugas.denda.index') }}" class="menu-item">
            <span class="menu-icon"><i class="fas fa-exclamation-circle"></i></span>
            <span>Denda</span>
        </a>

        <div class="menu-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="cursor: pointer;">
            <span class="menu-icon"><i class="fas fa-sign-out-alt"></i></span>
            <span>Logout</span>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <div class="header">
            <h1>Kelola Peminjaman</h1>
            <div class="profile-icon"></div>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Section Header -->
            <div class="section-header">
                <h3 class="section-title">Tabel Peminjaman Buku</h3>
                <button class="btn-pdf">
                    <i class="fas fa-download"></i> Unduh pdf
                </button>
            </div>

            <!-- Table -->
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Kode Buku</th>
                            <th>Judul Buku</th>
                            <th>Tanggal pinjam</th>
                            <th>Tanggal kembali</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($peminjamans as $peminjaman)
                            <tr>
                                <td>{{ $peminjaman->kode_peminjaman }}</td>
                                <td>{{ $peminjaman->buku->judul ?? '-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d-m-Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d-m-Y') }}</td>
                                <td>
                                    <span class="status-badge status-{{ $peminjaman->status }}">
                                        {{ ucfirst($peminjaman->status) }}
                                    </span>
                                </td>
                                <td>
                                    <button class="btn-ubah-status" data-id="{{ $peminjaman->id }}" data-status="{{ $peminjaman->status }}" onclick="openModal(this.getAttribute('data-id'), this.getAttribute('data-status'))">
                                        Ubah Status
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 30px; color: #999;">
                                    Belum ada data peminjaman
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal untuk ubah status -->
    <div id="statusModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <div class="modal-header">Ubah Status Peminjaman</div>
            <form id="statusForm" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="status">Pilih Status:</label>
                    <select id="status" name="status" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="setuju">Setuju</option>
                        <option value="tolak">Tolak</option>
                        <option value="dipinjam">Dipinjam</option>
                        <option value="terlambat">Terlambat</option>
                        <option value="kembali">Kembali</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
                    <button type="submit" class="btn-submit">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <form id="logout-form" action="{{ route('auth.logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <script>
        function openModal(peminjamanId, currentStatus) {
            document.getElementById('statusModal').style.display = 'block';
            document.getElementById('status').value = currentStatus;
            document.getElementById('statusForm').action = `/petugas/peminjaman/${peminjamanId}/status`;
        }

        function closeModal() {
            document.getElementById('statusModal').style.display = 'none';
        }

        window.onclick = function(event) {
            var modal = document.getElementById('statusModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>
