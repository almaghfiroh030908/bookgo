<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - BOOKGO</title>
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
            display: grid;
            grid-template-columns: 1fr;
            gap: 30px;
        }

        .content-left {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .welcome-section {
            margin-bottom: 10px;
        }

        .welcome-section h2 {
            color: #8b6f47;
            font-size: 24px;
            margin-bottom: 5px;
        }

        .welcome-section p {
            color: #999;
            font-size: 14px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 10px;
        }

        .stat-card {
            background: linear-gradient(135deg, #8b6f47 0%, #a0845c 100%);
            color: white;
            padding: 25px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .stat-icon {
            font-size: 40px;
            opacity: 0.8;
        }

        .stat-content h3 {
            font-size: 12px;
            font-weight: 500;
            margin-bottom: 5px;
            opacity: 0.9;
        }

        .stat-content p {
            font-size: 24px;
            font-weight: bold;
        }

        .activity-section {
            background: white;
            border-radius: 10px;
            padding: 0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .activity-header {
            background-color: #8b6f47;
            color: white;
            padding: 15px 20px;
            font-weight: 600;
        }

        .activity-content {
            padding: 20px;
        }

        .activity-table {
            width: 100%;
            border-collapse: collapse;
        }

        .activity-table tr {
            border-bottom: 1px solid #e0e0e0;
        }

        .activity-table tr:last-child {
            border-bottom: none;
        }

        .activity-table td {
            padding: 15px 0;
            font-size: 13px;
        }

        .activity-table td:first-child {
            width: 40%;
        }

        .activity-table td:nth-child(2) {
            width: 30%;
        }

        .activity-table td:last-child {
            text-align: right;
            color: #999;
            font-size: 12px;
        }

        .time-badge {
            color: #999;
            font-size: 12px;
        }

        .denda-info {
            color: #d32f2f;
            font-size: 11px;
            margin-top: 3px;
        }

        .sidebar-section {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .low-stock-grid {
            display: grid;
            gap: 15px;
        }

        .low-stock-card {
            background: #fff9f7;
            border-left: 4px solid #d32f2f;
            padding: 15px;
            border-radius: 6px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .low-stock-card-info h4 {
            color: #333;
            font-size: 14px;
            margin: 0 0 4px 0;
            font-weight: 600;
        }

        .low-stock-card-info p {
            color: #999;
            font-size: 12px;
            margin: 0;
        }

        .low-stock-card-stok {
            text-align: right;
        }

        .low-stock-card-stok .stock-badge {
            display: inline-block;
            background: #ffebee;
            color: #d32f2f;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .low-stock-card-stok a {
            display: inline-block;
            color: #8b6f47;
            text-decoration: none;
            font-weight: 500;
            font-size: 12px;
            padding: 6px 12px;
            border: 1px solid #8b6f47;
            border-radius: 4px;
            transition: all 0.3s;
        }

        .low-stock-card-stok a:hover {
            background: #8b6f47;
            color: white;
        }

        .empty-state {
            padding: 30px 20px;
            text-align: center;
            color: #999;
        }

        .empty-state-icon {
            font-size: 48px;
            color: #4caf50;
            margin-bottom: 12px;
            display: block;
        }

        .sidebar-section h3 {
            color: #8b6f47;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .book-item {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
        }

        .book-item:last-child {
            margin-bottom: 0;
        }

        .book-cover {
            width: 60px;
            height: 80px;
            background-color: #f0f0f0;
            border-radius: 4px;
            flex-shrink: 0;
        }

        .book-info h4 {
            color: #333;
            font-size: 13px;
            margin-bottom: 3px;
            line-height: 1.3;
        }

        .book-info p {
            color: #999;
            font-size: 11px;
            line-height: 1.3;
        }

        .user-info {
            margin-bottom: 20px;
            padding: 15px;
            background-color: #f9f9f9;
            border-radius: 8px;
            text-align: center;
            font-size: 14px;
        }

        .user-info strong {
            color: #8b6f47;
        }

        .logout-btn {
            display: block;
            width: 100%;
            padding: 10px 20px;
            background-color: #d32f2f;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            font-size: 14px;
            margin-top: 10px;
        }

        .logout-btn:hover {
            background-color: #c62828;
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .content {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo"><i class="fas fa-book"></i> BOOKGO</div>
        
        <a href="{{ route('admin.dashboard') }}" class="menu-item active">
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
        
        <a href="{{ route('admin.pengembalian.index') }}" class="menu-item">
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

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <div class="header">
            <h1>Dashboard Admin</h1>
            <div class="profile-icon"></div>
        </div>

        <!-- Content -->
        <div class="content">
            <div class="content-left">
                <!-- Welcome Section -->
                <div class="welcome-section">
                    <h2>Selamat Datang!</h2>
                    <p>Ringkasan statistik bookgo hari ini</p>
                </div>

                <!-- Stats Grid -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-book"></i></div>
                        <div class="stat-content">
                            <h3>Total Buku</h3>
                            <p>50</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-users"></i></div>
                        <div class="stat-content">
                            <h3>Total Pengguna</h3>
                            <p>60</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-list-check"></i></div>
                        <div class="stat-content">
                            <h3>Peminjaman Aktif</h3>
                            <p>20</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-clock"></i></div>
                        <div class="stat-content">
                            <h3>Menunggu Verifikasi</h3>
                            <p>10</p>
                        </div>
                    </div>
                </div>

                <!-- Activity Section -->
                <div class="activity-section">
                    <div class="activity-header">Aktivitas Terbaru</div>
                    <div class="activity-content">
                        <table class="activity-table">
                            <tbody>
                                <tr>
                                    <td>Wonu Meminjam buku Laut Bercerita</td>
                                    <td></td>
                                    <td><span class="time-badge">10 Menit Lalu</span></td>
                                </tr>
                                <tr>
                                    <td>Ohyul Meminjam buku Act Of Money</td>
                                    <td></td>
                                    <td><span class="time-badge">4 Menit Lalu</span></td>
                                </tr>
                                <tr>
                                    <td>Martin Mengembalikan buku puisi<br><span class="denda-info">Terlambat 2 hari [DENDA RP10.000]</span></td>
                                    <td></td>
                                    <td><span class="time-badge">8 Menit Lalu</span></td>
                                </tr>
                                <tr>
                                    <td>Hanifah mengajukan pinjam buku cepat kaya</td>
                                    <td></td>
                                    <td><span class="time-badge">1 Jam Lalu</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Low Stock Books Section -->
                <div class="activity-section">
                    <div class="activity-header">⚠️ Buku dengan Stok Rendah (≤ 5)</div>
                    <div class="activity-content">
                        <div id="lowStockContainer" class="low-stock-grid">
                            <!-- Content will be loaded here by JavaScript -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form id="logout-form" action="{{ route('auth.logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <script>
        // Function to fetch and render low stock books
        function loadLowStockBooks() {
            fetch('{{ route("admin.api.lowstock") }}')
                .then(response => response.json())
                .then(data => {
                    const container = document.getElementById('lowStockContainer');
                    
                    if (data.length === 0) {
                        container.innerHTML = `
                            <div class="empty-state">
                                <i class="fas fa-check-circle empty-state-icon"></i>
                                <p style="margin: 0; font-weight: 500;">Semua buku memiliki stok yang cukup ✓</p>
                            </div>
                        `;
                    } else {
                        container.innerHTML = data.map(book => `
                            <div class="low-stock-card">
                                <div class="low-stock-card-info">
                                    <h4>${book.judul}</h4>
                                    <p>${book.penulis}</p>
                                </div>
                                <div class="low-stock-card-stok">
                                    <div class="stock-badge">Stok: ${book.stok}</div>
                                    <br>
                                    <a href="/admin/buku/${book.id}/edit">Edit Stok</a>
                                </div>
                            </div>
                        `).join('');
                    }
                })
                .catch(error => console.error('Error loading low stock books:', error));
        }

        // Load on page load
        document.addEventListener('DOMContentLoaded', loadLowStockBooks);

        // Refresh every 30 seconds (real-time)
        setInterval(loadLowStockBooks, 30000);
    </script>
</body>
</html>
