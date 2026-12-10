<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

/**
 * Kelola akun Admin / Operator. Hanya Admin (dibatasi di routes/web.php).
 */
class StaffController extends Controller
{
    public function index()
    {
        $users = User::whereIn('role', ['admin', 'operator'])
            ->orderBy('role')
            ->orderBy('name')
            ->get();

        return view('staff.index', compact('users'));
    }

    public function create()
    {
        return view('staff.create', ['user' => new User(['role' => 'operator'])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'username' => ['required', 'string', 'alpha_dash', 'min:3', 'max:50', 'unique:users,username'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email'],
            'role' => ['required', Rule::in(['admin', 'operator'])],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        User::create([
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'role' => $data['role'],
            'password' => Hash::make($data['password']),
        ]);

        return to_route('staff.index')->with('success', 'Akun staff berhasil dibuat.');
    }

    public function edit(User $user)
    {
        return view('staff.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'username' => ['required', 'string', 'alpha_dash', 'min:3', 'max:50',
                Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['required', 'email', 'max:120',
                Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(['admin', 'operator'])],
            'password' => ['nullable', 'confirmed', 'min:8'],
        ]);

        // Cegah admin mengunci diri sendiri
        if ($user->id === Auth::id() && $data['role'] !== $user->role) {
            return back()
                ->withErrors(['role' => 'Anda tidak dapat mengubah role akun Anda sendiri.'])
                ->withInput();
        }

        $user->fill([
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'role' => $data['role'],
        ]);

        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return to_route('staff.index')->with('success', 'Akun staff berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->withErrors(['delete' => 'Anda tidak dapat menghapus akun Anda sendiri.']);
        }

        if ($user->isAdmin() && User::where('role', 'admin')->count() <= 1) {
            return back()->withErrors(['delete' => 'Admin terakhir tidak boleh dihapus.']);
        }

        $user->delete();

        return to_route('staff.index')->with('success', 'Akun staff berhasil dihapus.');
    }
}
