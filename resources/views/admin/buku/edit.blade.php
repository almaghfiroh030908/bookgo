<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku - BOOKGO</title>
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
            max-width: 850px;
            margin: 0 auto;
        }

        .form-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            align-items: start;
        }

        .cover-upload-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
            width: 100%;
        }

        .form-inputs-section {
            display: flex;
            flex-direction: column;
            gap: 0;
            width: 100%;
        }

        .form-title {
            color: #8b6f47;
            font-size: 24px;
            margin-bottom: 25px;
            font-weight: 600;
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
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #8b6f47;
            box-shadow: 0 0 5px rgba(139, 111, 71, 0.3);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }

        .btn-submit {
            background-color: #8b6f47;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: background-color 0.3s;
        }

        .btn-submit:hover {
            background-color: #a0845c;
        }

        .btn-cancel {
            background-color: #ddd;
            color: #333;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            font-size: 14px;
            font-weight: 600;
            transition: background-color 0.3s;
        }

        .btn-cancel:hover {
            background-color: #ccc;
        }

        .error-message {
            color: #721c24;
            font-size: 13px;
            margin-top: 5px;
        }

        .form-group.error input {
            border-color: #721c24;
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
                max-width: 100%;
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
        
        <a href="{{ route('admin.buku.index') }}" class="menu-item active">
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

    <!-- Main Container -->
    <div class="main-container">
        <!-- Header -->
        <div class="header">
            <h1>Edit Buku</h1>
            <div class="profile-icon"></div>
        </div>

        <!-- Content -->
        <div class="content">
            <div class="form-container">
                <h2 class="form-title">Edit Data Buku</h2>
                <form action="{{ route('admin.buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-wrapper">
                        <!-- Cover Upload Section -->
                        <div class="cover-upload-section">
                            <div id="coverPreview" style="width: 220px; height: 320px; background: #e9ecef; border-radius: 8px; display: flex; align-items: center; justify-content: center; overflow: hidden; border: 2px dashed #d4a574;">
                                @if($buku->cover)
                                    <img src="{{ asset('storage/' . $buku->cover) }}" alt="cover" style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <i class="fas fa-image" style="font-size: 60px; color: #bbb;"></i>
                                @endif
                            </div>
                            <div style="width: 100%; text-align: center;">
                                <input type="file" id="cover" name="cover" accept="image/*" style="width: 100%; padding: 12px; border: 2px solid #d4a574; border-radius: 5px; cursor: pointer; background: white;">
                                <small style="color: #999; display: block; margin-top: 8px;">JPG, PNG, GIF (Max 2MB)</small>
                                @error('cover')
                                    <div class="error-message" style="margin-top: 8px;">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Form Inputs Section -->
                        <div class="form-inputs-section">
                    
                    <div class="form-group @error('judul') error @enderror">
                        <label for="judul">Judul Buku *</label>
                        <input type="text" id="judul" name="judul" value="{{ old('judul', $buku->judul) }}" required placeholder="Masukkan judul buku">
                        @error('judul')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group @error('penulis') error @enderror">
                        <label for="penulis">Penulis *</label>
                        <input type="text" id="penulis" name="penulis" value="{{ old('penulis', $buku->penulis) }}" required placeholder="Masukkan nama penulis">
                        @error('penulis')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group @error('kategori') error @enderror">
                        <label for="kategori">Kategori *</label>
                        <input type="text" id="kategori" name="kategori" value="{{ old('kategori', $buku->kategori) }}" required placeholder="Masukkan kategori buku">
                        @error('kategori')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group @error('stok') error @enderror">
                        <label for="stok">Stok *</label>
                        <input type="number" id="stok" name="stok" value="{{ old('stok', $buku->stok) }}" required min="0" placeholder="Masukkan jumlah stok">
                        @error('stok')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group @error('tahun') error @enderror">
                        <label for="tahun">Tahun Terbit</label>
                        <input type="number" id="tahun" name="tahun" value="{{ old('tahun', $buku->tahun) }}" min="1900" placeholder="Masukkan tahun terbit buku">
                        @error('tahun')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group @error('sinopsi') error @enderror">
                        <label for="sinopsi">Sinopsi</label>
                        <textarea id="sinopsi" name="sinopsi" placeholder="Masukkan sinopsi buku (opsional)">{{ old('sinopsi', $buku->sinopsi) }}</textarea>
                        @error('sinopsi')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                        <a href="{{ route('admin.buku.index') }}" class="btn-cancel">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    </div>

                    <div class="form-group" style="border-top:2px solid #e0e0e0; padding-top:20px; margin-top:20px;">
                        <label style="display:block; margin-bottom:14px; font-weight:600; color:#8b6f47;">Tampilkan di :</label>
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px;">
                            <label style="display:flex; align-items:center; gap:8px; font-weight:500; color:#8b6f47; cursor:pointer;">
                                <input type="checkbox" name="is_populer" {{ old('is_populer', $buku->is_populer) ? 'checked' : '' }} style="width:20px; height:20px; cursor:pointer;">
                                <span>Buku Populer</span>
                            </label>
                            <label style="display:flex; align-items:center; gap:8px; font-weight:500; color:#8b6f47; cursor:pointer;">
                                <input type="checkbox" name="is_rekomendasi" {{ old('is_rekomendasi', $buku->is_rekomendasi) ? 'checked' : '' }} style="width:20px; height:20px; cursor:pointer;">
                                <span>Rekomendasi</span>
                            </label>
                            <label style="display:flex; align-items:center; gap:8px; font-weight:500; color:#8b6f47; cursor:pointer;">
                                <input type="checkbox" name="is_koleksi" {{ old('is_koleksi', $buku->is_koleksi) ? 'checked' : '' }} style="width:20px; height:20px; cursor:pointer;">
                                <span>Koleksi User</span>
                            </label>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <form id="logout-form" action="{{ route('auth.logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <script>
        document.getElementById('cover').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    const preview = document.getElementById('coverPreview');
                    preview.innerHTML = '<img src="' + event.target.result + '" style="width: 100%; height: 100%; object-fit: cover;">';
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>
