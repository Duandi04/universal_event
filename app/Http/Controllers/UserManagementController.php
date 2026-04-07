<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        $currentUser = auth()->user();
        $query = User::with('roles')->latest();

        // Restriction: Kemahasiswaan can only manage 'peserta'
        if ($currentUser->hasRole('admin-kemahasiswaan')) {
            $query->role('peserta');
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role') && $currentUser->hasRole('super-admin')) {
            $query->role($request->role);
        }

        $users = $query->paginate(15);
        
        $roles = $currentUser->hasRole('super-admin') 
            ? Role::all() 
            : Role::where('name', 'peserta')->get();

        return view('users.index', compact('users', 'roles'));
    }

    public function create()
    {
        $currentUser = auth()->user();
        $roles = $currentUser->hasRole('super-admin') 
            ? Role::all() 
            : Role::where('name', 'peserta')->get();
            
        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $currentUser = auth()->user();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|exists:roles,name',
        ]);

        // Restriction: Kemahasiswaan can only create 'peserta'
        if ($currentUser->hasRole('admin-kemahasiswaan') && $validated['role'] !== 'peserta') {
            abort(403, 'Anda hanya diIzinkan membuat akun peserta.');
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $user->assignRole($validated['role']);

        return redirect()->route('users.index')->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $currentUser = auth()->user();
        
        // Restriction
        if ($currentUser->hasRole('admin-kemahasiswaan') && !$user->hasRole('peserta')) {
            abort(403, 'Anda hanya diIzinkan mengelola akun peserta.');
        }

        $roles = $currentUser->hasRole('super-admin') 
            ? Role::all() 
            : Role::where('name', 'peserta')->get();

        return view('users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $currentUser = auth()->user();
        
        // Restriction
        if ($currentUser->hasRole('admin-kemahasiswaan') && !$user->hasRole('peserta')) {
            abort(403, 'Anda hanya diIzinkan mengelola akun peserta.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|exists:roles,name',
            'is_active' => 'boolean',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // Restriction: Kemahasiswaan can only set role to 'peserta'
        if ($currentUser->hasRole('admin-kemahasiswaan') && $validated['role'] !== 'peserta') {
            abort(403, 'Anda hanya diIzinkan memberikan role peserta.');
        }

        $userData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'is_active' => $request->has('is_active'),
        ];

        if ($request->filled('password')) {
            $userData['password'] = \Illuminate\Support\Facades\Hash::make($validated['password']);
        }

        $user->update($userData);
        $user->syncRoles([$validated['role']]);

        return redirect()->route('users.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function toggleStatus(User $user)
    {
        $currentUser = auth()->user();
        
        // Restriction
        if ($currentUser->hasRole('admin-kemahasiswaan') && !$user->hasRole('peserta')) {
            abort(403, 'Anda hanya diIzinkan mengelola akun peserta.');
        }

        $user->is_active = !$user->is_active;
        $user->save();

        return redirect()->back()->with('success', 'Status pengguna berhasil diubah.');
    }
}
