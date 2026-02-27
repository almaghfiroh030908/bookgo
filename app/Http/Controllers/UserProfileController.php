<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user();
        return view('user.profile', compact('user'));
    }

    public function edit()
    {
        $user = auth()->user();
        return view('user.profile-edit', compact('user'));
    }

    public function update(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . auth()->id(),
            'password' => 'nullable|string|min:6|confirmed',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];

        $messages = [
            'name.required' => 'Username harus diisi',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'password.min' => 'Password minimal 6 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
            'profile_photo.image' => 'File harus berupa gambar',
            'profile_photo.mimes' => 'Format gambar hanya JPG, PNG, atau GIF',
            'profile_photo.max' => 'Ukuran gambar maksimal 2MB',
        ];

        $validated = $request->validate($rules, $messages);

        $user = auth()->user();
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        
        if ($request->filled('password')) {
            $user->password = bcrypt($validated['password']);
        }
        
        // Handle file upload
        if ($request->hasFile('profile_photo')) {
            try {
                $file = $request->file('profile_photo');
                
                if ($file->isValid()) {
                    $userId = auth()->id();
                    $filename = 'profile_' . $userId . '_' . time() . '.' . $file->getClientOriginalExtension();
                    
                    // Direktur penyimpanan
                    $destination = storage_path('app/public/profiles');
                    
                    // Buat folder jika belum ada
                    if (!file_exists($destination)) {
                        mkdir($destination, 0755, true);
                    }
                    
                    // Move file ke destination
                    if ($file->move($destination, $filename)) {
                        // Hapus file lama jika ada
                        if ($user->profile_photo) {
                            $oldFile = storage_path('app/public/' . $user->profile_photo);
                            if (file_exists($oldFile)) {
                                unlink($oldFile);
                            }
                        }
                        
                        // Simpan path ke database
                        $user->profile_photo = 'profiles/' . $filename;
                    }
                }
            } catch (\Exception $e) {
                return back()->withErrors(['profile_photo' => 'Gagal menyimpan foto'])->withInput();
            }
        }
        
        $user->save();

        return redirect()->route('user.profile.show')->with('success', 'Profil berhasil diperbarui!');
    }
}


