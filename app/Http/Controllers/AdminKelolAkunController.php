<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminKelolAkunController extends Controller
{
    public function index()
    {
        // redirect to users listing since this page now only manages regular users
        return redirect()->route('admin.users.index');
    }

    public function users()
    {
        $users = User::where('role', 'user')->get();
        return view('admin.kelolakun.index', compact('users'))->with('type', 'user');
    }

    public function petugas()
    {
        $users = User::where('role', 'petugas')->get();
        return view('admin.kelolakun.petugas', compact('users'));
    }

    public function destroy(User $user)
    {
        // Prevent deleting the current logged-in user
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Tidak dapat menghapus akun yang sedang Anda gunakan');
        }

        $user->delete();
        return redirect()->back()->with('success', 'Data akun berhasil dihapus');
    }

    public function destroyPetugas(User $user)
    {
        // Prevent deleting the current logged-in user
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Tidak dapat menghapus akun yang sedang Anda gunakan');
        }

        $user->delete();
        return redirect()->back()->with('success', 'Data petugas berhasil dihapus');
    }

    public function edit(User $user)
    {
        return view('admin.kelolakun.edit', compact('user'));
    }

    public function editPetugas(User $user)
    {
        return view('admin.kelolakun.editPetugas', compact('user'));
    }

    public function createPetugas()
    {
        return view('admin.kelolakun.createPetugas');
    }

    public function storePetugas(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'role' => 'petugas',
        ]);

        return redirect()->route('admin.petugas.index')->with('success', 'Akun petugas berhasil ditambahkan');
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => 'user', // always keep role as user on this page
        ]);

        return redirect()->back()->with('success', 'Data akun berhasil diperbarui');
    }

    public function updatePetugas(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => 'petugas', // always keep role as petugas on this page
        ]);

        return redirect()->back()->with('success', 'Data petugas berhasil diperbarui');
    }
}
