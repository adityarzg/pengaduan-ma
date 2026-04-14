<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    /** Hanya super-admin & admin yang boleh mengakses */
    private function authorize()
    {
        if (!in_array(auth()->user()->role, ['super-admin', 'admin'])) {
            abort(403, 'Akses ditolak.');
        }
    }

    /** Daftar semua user internal */
    public function index(Request $request)
    {
        $this->authorize();

        $search = $request->get('search', '');
        $role   = $request->get('role', '');

        $query = User::where('type', 'internal');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('department', 'like', "%{$search}%");
            });
        }

        if (!empty($role)) {
            $query->where('role', $role);
        }

        // super-admin hanya bisa dilihat oleh super-admin
        if (auth()->user()->role !== 'super-admin') {
            $query->where('role', '!=', 'super-admin');
        }

        $users = $query->orderBy('name')->paginate(15)->appends($request->all());

        $roleCounts = [
            'all'         => User::where('type', 'internal')->count(),
            'super-admin' => User::where('type', 'internal')->where('role', 'super-admin')->count(),
            'admin'       => User::where('type', 'internal')->where('role', 'admin')->count(),
            'staff'       => User::where('type', 'internal')->where('role', 'staff')->count(),
        ];

        return view('helpdesk.users.index', compact('users', 'roleCounts', 'search', 'role'));
    }

    /** Form tambah user */
    public function create()
    {
        $this->authorize();
        return view('helpdesk.users.create');
    }

    /** Simpan user baru */
    public function store(Request $request)
    {
        $this->authorize();

        $rules = [
            'name'       => 'required|string|max:100',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|string|min:8|confirmed',
            'role'       => 'required|in:admin,staff',
            'department' => 'nullable|string|max:100',
            'phone'      => 'nullable|string|max:20',
        ];

        // Super-admin boleh membuat super-admin lain
        if (auth()->user()->role === 'super-admin') {
            $rules['role'] = 'required|in:super-admin,admin,staff';
        }

        $validated = $request->validate($rules);

        User::create([
            'name'             => $validated['name'],
            'email'            => $validated['email'],
            'password'         => Hash::make($validated['password']),
            'role'             => $validated['role'],
            'type'             => 'internal',
            'department'       => $validated['department'] ?? null,
            'phone'            => $validated['phone'] ?? null,
            'is_active'        => true,
            'email_verified_at' => now(),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun pengguna berhasil dibuat.');
    }

    /** Form edit user */
    public function edit(User $user)
    {
        $this->authorize();

        // Admin tidak boleh edit super-admin
        if ($user->role === 'super-admin' && auth()->user()->role !== 'super-admin') {
            abort(403, 'Anda tidak memiliki izin mengedit akun Super Admin.');
        }

        return view('helpdesk.users.edit', compact('user'));
    }

    /** Update user */
    public function update(Request $request, User $user)
    {
        $this->authorize();

        if ($user->role === 'super-admin' && auth()->user()->role !== 'super-admin') {
            abort(403, 'Anda tidak memiliki izin mengubah akun Super Admin.');
        }

        $rules = [
            'name'       => 'required|string|max:100',
            'email'      => 'required|email|unique:users,email,' . $user->id,
            'role'       => 'required|in:admin,staff',
            'department' => 'nullable|string|max:100',
            'phone'      => 'nullable|string|max:20',
            'is_active'  => 'nullable|boolean',
            'password'   => 'nullable|string|min:8|confirmed',
        ];

        if (auth()->user()->role === 'super-admin') {
            $rules['role'] = 'required|in:super-admin,admin,staff';
        }

        $validated = $request->validate($rules);

        $updateData = [
            'name'       => $validated['name'],
            'email'      => $validated['email'],
            'role'       => $validated['role'],
            'department' => $validated['department'] ?? null,
            'phone'      => $validated['phone'] ?? null,
            'is_active'  => $request->boolean('is_active'),
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun pengguna berhasil diperbarui.');
    }

    /** Hapus (soft-delete) user */
    public function destroy(User $user)
    {
        $this->authorize();

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($user->role === 'super-admin' && auth()->user()->role !== 'super-admin') {
            abort(403, 'Anda tidak memiliki izin menghapus akun Super Admin.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun pengguna berhasil dihapus.');
    }

    /** Toggle aktif/nonaktif */
    public function toggleActive(User $user)
    {
        $this->authorize();

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $user->update(['is_active' => !$user->is_active]);

        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Akun berhasil {$status}.");
    }
}
