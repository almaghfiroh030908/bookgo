<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola User - BOOKGO</title>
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
        }

        thead {
            background-color: #f9f9f9;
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
            border-bottom: 1px solid #eee;
            color: #333;
            font-size: 14px;
        }

        tr:hover {
            background-color: #f5f5f5;
        }

        .status-aktif {
            background-color: #d4edda;
            color: #155724;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }

        .role-admin {
            background-color: #f8d7da;
            color: #721c24;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }

        .role-petugas {
            background-color: #fff3cd;
            color: #856404;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }

        .role-user {
            background-color: #d1ecf1;
            color: #0c5460;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-group {
            display: flex;
            gap: 8px;
        }

        .btn-edit {
            background-color: #8b6f47;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
            transition: background-color 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-edit:hover {
            background-color: #a0845c;
        }

        .btn-hapus {
            background-color: #dc3545;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
            transition: background-color 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-hapus:hover {
            background-color: #c82333;
        }

        .alert {
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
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

            .btn-group {
                flex-direction: column;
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
        
        <a href="{{ route('admin.pengembalian.index') }}" class="menu-item">
            <span class="menu-icon"><i class="fas fa-undo"></i></span>
            <span>Pengembalian</span>
        </a>
        
        <a href="{{ route('admin.denda.index') }}" class="menu-item">
            <span class="menu-icon"><i class="fas fa-exclamation-circle"></i></span>
            <span>Denda</span>
        </a>

        <a href="{{ route('admin.users.index') }}" class="menu-item active">
            <span class="menu-icon"><i class="fas fa-user"></i></span>
            <span>Kelola User</span>
        </a>        <a href="{{ route('admin.petugas.index') }}" class="menu-item">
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
            <h1>Kelola Data User</h1>
            <div class="profile-icon"></div>
        </div>

        <!-- Content -->
        <div class="content">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            <div class="content-header">
                <h2>
                    @if(isset($type) && $type === 'user')
                        Tabel Data User
                    @elseif(isset($type) && $type === 'petugas')
                        Tabel Data Petugas
                    @else
                        Tabel Data Akun
                    @endif
                </h2>
                <button class="btn-pdf" onclick="downloadPDF()">Unduh pdf</button>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Terdaftar</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>

                            <td>{{ $user->created_at->format('d/m/Y') }}</td>
                            <td>
                                <span class="status-aktif">Aktif</span>
                            </td>
                            <td>
                                <div class="btn-group">
                                            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn-edit">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-hapus">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: #999;">Tidak ada data akun</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <form id="logout-form" action="{{ route('auth.logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <script>
        function downloadPDF() {
            alert('Fitur download PDF akan segera tersedia');
        }
    </script>
</body>
</html>
