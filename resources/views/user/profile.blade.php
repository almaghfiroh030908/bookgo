<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - BOOKGO</title>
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
        .profile-pic {
            text-align: center;
            margin-bottom: 40px;
            position: relative;
        }
        .avatar {
            width: 120px;
            height: 120px;
            background: #d3d3d3;
            border-radius: 50%;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        .edit-avatar {
            position: absolute;
            bottom: 0;
            right: 40%;
            background: #8b6f47;
            color: white;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: 3px solid white;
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
        .btn-edit {
            width: 100%;
            padding: 12px;
            background: #8b6f47;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 20px;
        }
        .btn-edit:hover {
            background: #a0845c;
        }
        .alert {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
    </style>
</head>
<body>
    @include('partials.navbar')

    <div class="container-profile">
        <div class="header-profile">
            <h1>Profil Saya</h1>
            <form action="{{ route('auth.logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="logout-btn" title="Logout">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
            </form>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="profile-pic">
            <div class="avatar">
                @if($user->profile_photo)
                    <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="profile" style="width:100%; height:100%; border-radius:50%; object-fit:cover;">
                @else
                    <i class="fas fa-user" style="font-size:48px; color:#999;"></i>
                @endif
            </div>
        </div>

        <form action="{{ route('user.profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Username</label>
                <input type="text" id="name" name="name" value="{{ $user->name }}" readonly style="background:#f5f5f5; cursor:not-allowed;">
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ $user->email }}" readonly style="background:#f5f5f5; cursor:not-allowed;">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" value="••••••" readonly style="background:#f5f5f5; cursor:not-allowed;">
            </div>

            <a href="{{ route('user.profile.edit') }}" class="btn-edit" style="display:block; text-align:center; text-decoration:none; background:#8b6f47; color:white;">
                Edit Profil
            </a>
        </form>
    </div>
</body>
</html>
