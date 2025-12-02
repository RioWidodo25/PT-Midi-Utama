<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->get();
        
        return Inertia::render('Admin/Users/Index', [
            'users' => $users,
            'user' => auth()->user()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik' => 'required|string|unique:users,nik|max:20',
            'name' => 'required|string|max:255',
            'pin' => 'required|string|size:6',
            'role' => 'required|in:admin,user',
        ]);

        User::create([
            'nik' => $validated['nik'],
            'name' => $validated['name'],
            'email' => strtolower($validated['nik']) . '@otd.com', // Generate email from NIK
            'pin' => Hash::make($validated['pin']),
            'password' => Hash::make('password'), // Default password
            'role' => $validated['role'],
        ]);

        return redirect()->back()->with('success', 'User berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'nik' => 'required|string|max:20|unique:users,nik,' . $id,
            'name' => 'required|string|max:255',
            'role' => 'required|in:admin,user',
        ]);

        $user->update([
            'nik' => $validated['nik'],
            'name' => $validated['name'],
            'role' => $validated['role'],
        ]);

        // Update PIN if provided
        if ($request->filled('pin')) {
            $request->validate([
                'pin' => 'string|size:6',
            ]);
            $user->update([
                'pin' => Hash::make($request->pin),
            ]);
        }

        return redirect()->back()->with('success', 'User berhasil diupdate');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Prevent deleting own account
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Anda tidak bisa menghapus akun sendiri');
        }

        $user->delete();

        return redirect()->back()->with('success', 'User berhasil dihapus');
    }
}
