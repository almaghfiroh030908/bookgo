<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Petugas - BOOKGO</title>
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

        .form-container {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .form-container h2 {
            color: #8b6f47;
            font-size: 24px;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #8b6f47;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #8b6f47;
            box-shadow: 0 0 5px rgba(139, 111, 71, 0.3);
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 30px;
            justify-content: flex-end;
        }

        .btn-cancel {
            background-color: #ddd;
            color: #333;
            padding: 12px 24px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
        }

        .btn-cancel:hover {
            background-color: #ccc;
        }

        .btn-submit {
            background-color: #8b6f47;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-submit:hover {
            background-color: #a0845c;
        }

        .alert {
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .error-text {
            color: #721c24;
            font-size: 12px;
            margin-top: 5px;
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

            .form-container {
                padding: 20px;
            }

            .form-actions {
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

        <a href="{{ route('admin.users.index') }}" class="menu-item">
            <span class="menu-icon"><i class="fas fa-user"></i></span>
            <span>Kelola User</span>
        </a>
        <a href="{{ route('admin.petugas.index') }}" class="menu-item active">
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
            <h1>Edit Data Petugas</h1>
            <div class="profile-icon"></div>
        </div>

        <!-- Content -->
        <div class="content">
            <div class="form-container">
                <h2>Edit Data Petugas</h2>

                @if($errors->any())
                    <div class="alert alert-error">
                        <ul style="margin-left: 20px;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.petugas.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="name">Nama</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <input type="hidden" name="role" value="petugas">

                    <div class="form-actions">
                        <a href="{{ route('admin.petugas.index') }}" class="btn-cancel">Batal</a>
                        <button type="submit" class="btn-submit">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <form id="logout-form" action="{{ route('auth.logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
</body>
</html>
