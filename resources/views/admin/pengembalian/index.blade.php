<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kelola Pengembalian - BOOKGO</title>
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
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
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

        .main-container {
            margin-left: 263px;
            flex: 1;
            display: flex;
            flex-direction: column;
            height: 100vh;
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

        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .content-header h2 {
            color: #8b6f47;
            font-size: 24px;
            font-weight: 600;
        }

        .btn-pdf {
            background-color: #6c5c45;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s;
        }

        .btn-pdf:hover {
            background-color: #8b6f47;
        }

        .table-container {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fef9f3;
        }

        thead {
            background-color: #f0e6d2;
            border-bottom: 2px solid #ddd;
        }

        th {
            padding: 15px;
            text-align: left;
            color: #8b6f47;
            font-weight: 600;
            font-size: 14px;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #e0d5c8;
            color: #333;
            font-size: 14px;
        }

        tr:hover {
            background-color: #f5ead5;
        }

        .status-tepat {
            color: #8b6f47;
            font-weight: 600;
        }

        .status-terlambat {
            color: #d32f2f;
            font-weight: 600;
        }

        .status-pending {
            color: #ff9800;
            font-weight: 600;
        }

        .status-approved {
            color: #1976d2;
            font-weight: 600;
        }

        .status-returned {
            color: #388e3c;
            font-weight: 600;
        }

        .denda-value {
            font-weight: 600;
            color: #333;
        }

        .btn-ubah {
            background-color: #8b6f47;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
            transition: background-color 0.3s;
        }

        .btn-ubah:hover {
            background-color: #a0845c;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 30px;
            border-radius: 10px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
        }

        .modal-header h2 {
            color: #8b6f47;
            font-size: 20px;
        }

        .close {
            color: #aaa;
            font-size: 28px;
            cursor: pointer;
            background: none;
            border: none;
        }

        .close:hover {
            color: #000;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            color: #8b6f47;
            font-weight: 600;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }

        .form-group select:focus {
            outline: none;
            border-color: #8b6f47;
            box-shadow: 0 0 5px rgba(139, 111, 71, 0.3);
        }

        .modal-footer {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }

        .btn-cancel {
            background-color: #ddd;
            color: #333;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-cancel:hover {
            background-color: #ccc;
        }

        .btn-submit {
            background-color: #8b6f47;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-submit:hover {
            background-color: #a0845c;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-container {
                margin-left: 0;
            }

            .content {
                padding: 15px 20px;
            }

            table {
                font-size: 12px;
            }

            th, td {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo"><i class="fas fa-book"></i> BOOKGO</div>
        
        <a href="{{ route('admin.dashboard') }}" class="menu-item">
            <span class="menu-icon"><i class="fas fa-home"></i></span>
            <span>Dashboard</span>
        </a>
        
        <a href="{{ route('admin.buku.index') }}" class="menu-item">
            <span class="menu-icon"><i class="fas fa-book"></i></span>
            <span>Buku</span>
        </a>
        
        <a href="{{ route('admin.peminjaman.index') }}" class="menu-item">
            <span class="menu-icon"><i class="fas fa-clipboard-list"></i></span>
            <span>Peminjaman</span>
        </a>
        
        <a href="{{ route('admin.pengembalian.index') }}" class="menu-item active">
            <span class="menu-icon"><i class="fas fa-undo"></i></span>
            <span>Pengembalian</span>
        </a>
        
        <a href="{{ route('admin.denda.index') }}" class="menu-item">
            <span class="menu-icon"><i class="fas fa-exclamation-circle"></i></span>
            <span>Denda</span>
        </a>

        <a href="{{ route('admin.users.index') }}" class="menu-item">
            <span class="menu-icon"><i class="fas fa-user"></i></span>
            <span>Kelola User</span>
        </a>
        <a href="{{ route('admin.petugas.index') }}" class="menu-item">
            <span class="menu-icon"><i class="fas fa-id-badge"></i></span>
            <span>Kelola Petugas</span>
        </a>

        <div class="menu-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="cursor: pointer;">
            <span class="menu-icon"><i class="fas fa-sign-out-alt"></i></span>
            <span>Logout</span>
        </div>
    </div>

    <!-- Main Container -->
    <div class="main-container">
        <!-- Header -->
        <div class="header">
            <h1>Kelola Pengembalian</h1>
            <div class="profile-icon"></div>
        </div>

        <!-- Content -->
        <div class="content">
            <div class="content-header">
                <h2>Tabel Pengembalian Buku</h2>
                <button class="btn-pdf" onclick="downloadPDF()">Unduh pdf</button>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Kode Buku</th>
                            <th>Judul Buku</th>
                            <th>Nama</th>
                            <th>Tanggal pinjam</th>
                            <th>Tanggal kembali</th>
                            <th>Status</th>
                            <th>Denda</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pengembaliaan as $item)
                        <tr>
                            <td>JWW-20260320-782</td>
                            <td>{{ $item->buku->judul ?? 'N/A' }}</td>
                            <td>{{ $item->user->name ?? 'N/A' }}</td>
                            <td>{{ $item->tanggal_pinjam ? \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y') : 'N/A' }}</td>
                            <td>{{ $item->tanggal_kembali ? \Carbon\Carbon::parse($item->tanggal_kembali)->format('d-m-Y') : 'N/A' }}</td>
                            <td>
                                @switch($item->status)
                                    @case('dipinjam')
                                        <span class="status-tepat">Dipinjam</span>
                                        @break
                                    @case('terlambat')
                                        <span class="status-terlambat">Terlambat</span>
                                        @break
                                    @case('menunggu_pengembalian')
                                        <span class="status-pending">Menunggu Pengembalian</span>
                                        @break
                                    @case('disetujui_pengembalian')
                                        <span class="status-approved">Disetujui Pengembalian</span>
                                        @break
                                    @case('kembali')
                                        <span class="status-returned">Kembali</span>
                                        @break
                                    @default
                                        <span>{{ $item->status }}</span>
                                @endswitch
                            </td>
                            <td>
                                @php
                                    // Calculate fine based on days late
                                    $fine = 0;
                                    if ($item->tanggal_kembali && \Carbon\Carbon::parse($item->tanggal_kembali)->isPast()) {
                                        $daysLate = \Carbon\Carbon::parse($item->tanggal_kembali)->diffInDays(\Carbon\Carbon::now());
                                        $fine = $daysLate * 5000; // Rp 5000 per day
                                    }
                                    if ($fine > 0) {
                                        echo '<span class="denda-value">Rp' . number_format($fine, 0, ',', '.') . '</span>';
                                    } else {
                                        echo '-';
                                    }
                                @endphp
                            </td>
                            <td>
                                <button class="btn-ubah" data-id="{{ $item->id }}" data-status="{{ $item->status }}" onclick="openStatusModal(this.dataset.id, this.dataset.status)">Ubah Status</button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" style="text-align: center; color: #999;">Tidak ada data pengembalian</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Status Modal -->
    <div id="statusModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Ubah Status Pengembalian</h3>
                <span class="close" onclick="closeStatusModal()">&times;</span>
            </div>
            <form id="statusForm" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="statusSelect">Pilih Status:</label>
                    <select id="statusSelect" name="status" required>
                        <option value="dipinjam">Dipinjam</option>
                        <option value="terlambat">Terlambat</option>
                        <option value="menunggu_pengembalian">Menunggu Pengembalian</option>
                        <option value="disetujui_pengembalian">Disetujui Pengembalian</option>
                        <option value="kembali">Kembali</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeStatusModal()">Batal</button>
                    <button type="submit" class="btn-submit">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <form id="logout-form" action="{{ route('auth.logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <script>
        function downloadPDF() {
            alert('Fitur download PDF akan segera tersedia');
        }

        function openStatusModal(id, currentStatus) {
            const modal = document.getElementById('statusModal');
            const statusForm = document.getElementById('statusForm');
            const statusSelect = document.getElementById('statusSelect');
            
            // Set the form action to the confirm route
            statusForm.action = `/admin/pengembalian/${id}/confirm`;
            
            // Set current status in the dropdown
            statusSelect.value = currentStatus;
            
            // Show the modal
            modal.style.display = 'block';
        }

        function closeStatusModal() {
            const modal = document.getElementById('statusModal');
            modal.style.display = 'none';
        }

        // Close modal when clicking outside of it
        window.onclick = function(event) {
            const modal = document.getElementById('statusModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }

        // Handle form submission
        document.getElementById('statusForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const url = this.action;
            
            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                },
                body: formData
            })
            .then(response => {
                if (response.ok) {
                    // Reload the page to show updated data
                    window.location.reload();
                } else {
                    alert('Gagal mengubah status');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan');
            });
        });
    </script>
</body>
</html>
