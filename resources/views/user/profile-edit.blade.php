<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - BOOKGO</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <style>
        body { background: #fef9f3; }
        .container-profile {
            max-width: 600px;
            margin: 60px auto;
            padding: 40px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .header-profile {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }
        .header-profile h1 {
            color: #8b6f47;
            font-size: 28px;
            margin: 0;
        }
        .logout-btn {
            background: none;
            border: none;
            color: #dc3545;
            font-size: 24px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .form-group {
            margin-bottom: 24px;
        }
        .form-group label {
            display: block;
            color: #8b6f47;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }
        .form-group input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d4a574;
            border-radius: 6px;
            font-size: 14px;
            background: white;
        }
        .form-group input:focus {
            outline: none;
            border-color: #8b6f47;
            box-shadow: 0 0 5px rgba(139, 111, 71, 0.2);
        }
        .btn-group {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }
        .btn-cancel {
            flex: 1;
            padding: 12px;
            background: #ddd;
            color: #333;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .btn-cancel:hover {
            background: #ccc;
        }
        .btn-save {
            flex: 1;
            padding: 12px;
            background: #8b6f47;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-save:hover {
            background: #a0845c;
        }
        .alert {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .photo-error {
            color: #dc3545;
            font-size: 13px;
            margin-top: 8px;
            display: block;
        }
        .photo-success {
            color: #28a745;
            font-size: 13px;
            margin-top: 8px;
            display: block;
        }
    </style>
</head>
<body>
    @include('partials.navbar')

    <div class="container-profile">
        <div class="header-profile">
            <h1>Edit Profil</h1>
            <form action="{{ route('auth.logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="logout-btn" title="Logout">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
            </form>
        </div>

        @if($errors->any())
            <div class="alert alert-danger" style="display:block; visibility:visible;">
                <strong>Terjadi Kesalahan:</strong>
                <ul style="margin-left: 20px; margin-top:8px; margin-bottom:0;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data" id="profileForm">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="profile_photo">Foto Profil</label>
                <div style="margin-bottom: 16px;">
                    <div class="avatar-preview" style="width: 120px; height: 120px; background: #d3d3d3; border-radius: 50%; margin: 0 auto; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                        @if(auth()->user()->profile_photo)
                            <img id="photoPreview" src="{{ asset('storage/' . auth()->user()->profile_photo) }}" alt="preview" style="width:100%; height:100%; object-fit:cover;">
                        @else
                            <i id="photoIcon" class="fas fa-user" style="font-size:48px; color:#999;"></i>
                        @endif
                    </div>
                </div>
                <input type="file" id="profile_photo" name="profile_photo" accept="image/*" style="width: 100%; padding: 8px; border: 1px dashed #d4a574; border-radius: 6px; cursor: pointer;">
                <small style="color: #999;">Format: JPG, PNG, GIF. Maksimal 2MB</small>
                @error('profile_photo')
                    <span class="photo-error">{{ $message }}</span>
                @enderror
                <span id="photoStatus" class="photo-success" style="display: none;"></span>
            </div>

            <div class="form-group">
                <label for="name">Username</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
            </div>

            <div class="form-group">
                <label for="password">Password Baru (Kosongkan jika tidak ingin mengubah)</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password baru">
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Konfirmasi password baru">
            </div>

            <div class="btn-group">
                <a href="{{ route('user.profile.show') }}" class="btn-cancel" id="btnCancel">Batal</a>
                <button type="submit" class="btn-save" id="btnSubmit">Simpan Perubahan</button>
            </div>
        </form>

        <script>
            // Form submission with better error handling
            document.getElementById('profileForm').addEventListener('submit', function(e) {
                const fileInput = document.getElementById('profile_photo');
                const file = fileInput.files[0];
                
                // Validasi file jika ada
                if (file) {
                    // Validasi ukuran (max 2MB = 2048 * 1024 bytes)
                    const maxSize = 2048 * 1024;
                    if (file.size > maxSize) {
                        e.preventDefault();
                        const statusDiv = document.getElementById('photoStatus');
                        statusDiv.textContent = 'File terlalu besar (max 2MB)';
                        statusDiv.style.color = '#dc3545';
                        statusDiv.style.display = 'block';
                        return false;
                    }
                    
                    // Validasi tipe file
                    const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
                    if (!allowedTypes.includes(file.type)) {
                        e.preventDefault();
                        const statusDiv = document.getElementById('photoStatus');
                        statusDiv.textContent = 'Format file harus JPG, PNG, atau GIF';
                        statusDiv.style.color = '#dc3545';
                        statusDiv.style.display = 'block';
                        return false;
                    }
                }
                
                const submitBtn = document.getElementById('btnSubmit');
                const originalText = submitBtn.textContent;
                submitBtn.textContent = 'Menyimpan...';
                submitBtn.disabled = true;
                
                // Form will submit normally, just show loading state
                setTimeout(function() {
                    if (!document.hidden) {
                        submitBtn.textContent = originalText;
                        submitBtn.disabled = false;
                    }
                }, 10000);
            });

            // Photo preview handler dengan validasi
            document.getElementById('profile_photo').addEventListener('change', function(e) {
                const file = e.target.files[0];
                const statusDiv = document.getElementById('photoStatus');
                statusDiv.style.display = 'none';
                
                if (file) {
                    // Validasi ukuran
                    const maxSize = 2048 * 1024;
                    if (file.size > maxSize) {
                        statusDiv.textContent = '⚠️ File terlalu besar (max 2MB)';
                        statusDiv.style.color = '#dc3545';
                        statusDiv.style.display = 'block';
                        this.value = '';
                        return;
                    }
                    
                    // Validasi tipe
                    const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
                    if (!allowedTypes.includes(file.type)) {
                        statusDiv.textContent = '⚠️ Format harus JPG, PNG, atau GIF';
                        statusDiv.style.color = '#dc3545';
                        statusDiv.style.display = 'block';
                        this.value = '';
                        return;
                    }
                    
                    // Preview gambar
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        const previewDiv = document.querySelector('.avatar-preview');
                        const icon = document.getElementById('photoIcon');
                        const img = document.getElementById('photoPreview');
                        
                        if (img) {
                            img.src = event.target.result;
                        } else {
                            if (icon) icon.remove();
                            const newImg = document.createElement('img');
                            newImg.id = 'photoPreview';
                            newImg.src = event.target.result;
                            newImg.style.cssText = 'width:100%; height:100%; object-fit:cover;';
                            previewDiv.appendChild(newImg);
                        }
                    };
                    reader.readAsDataURL(file);
                    
                    statusDiv.textContent = '✓ File siap untuk disimpan';
                    statusDiv.style.color = '#28a745';
                    statusDiv.style.display = 'block';
                }
            });
        </script>
    </div>
</body>
</html>
