<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    // Tampilkan list user (admin + bendahara)
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->get();
        return view('admin.manage-users.user', compact('users'));
    }

    // Simpan user baru
    public function store(Request $request)
    {
      
        $validated = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'role'     => ['required', Rule::in(['admin','bendahara'])],
            'password' => 'required|string|min:6|confirmed',
            'is_active'=> 'nullable',
        ]);

        $user = User::create([
            'name'  => $validated['name'],
            'email' => $validated['email'],
            'role'  => $validated['role'],
            'password' => $validated['password'],
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->route('admin.user.index')->with('success', 'User berhasil ditambahkan.');
    }

    // Update user (password opsional)
    public function update(Request $request, User $user)
{
    $validated = $request->validate([
        'name'     => 'required|string|max:100',
        'email'    => 'required|email|unique:users,email,' . $user->id,
        'role'     => ['required', Rule::in(['admin','bendahara'])],
        'password' => 'nullable|string|min:6|confirmed',
        'is_active'=> 'nullable|boolean',
    ]);

    // Update field standar
    $user->update([
        'name'      => $validated['name'],
        'email'     => $validated['email'],
        'role'      => $validated['role'],
        'is_active' => $request->has('is_active') ? 1 : 0,
    ]);

    // Jika password diisi baru disimpan
    if (!empty($validated['password'])) {
        $user->update([
            'password' => Hash::make($validated['password'])
        ]);
    }

    return redirect()->route('admin.user.index')->with('success', 'User berhasil diperbarui.');
}


    // Hapus user
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Optional safety: jangan hapus user sendiri
        if (auth()->id() === $user->id) {
            return redirect()->route('admin.user.index')->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }

        $user->delete();
        return redirect()->route('admin.user.index')->with('success', 'User berhasil dihapus.');
    }

    // Toggle aktif / nonaktif (bisa dipanggil via POST)
    public function toggleActive(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Jangan nonaktifkan diri sendiri
        if (auth()->id() === $user->id) {
            return redirect()->route('admin.user.index')->with('error', 'Anda tidak bisa menonaktifkan akun sendiri.');
        }

        $user->is_active = !$user->is_active;
        $user->save();

        return redirect()->route('admin.user.index')->with('success', 'Status user diperbarui.');
    }

    protected function sendFailedLoginResponse(Request $request)
{
    $user = \App\Models\User::where('email', $request->email)->first();

    if ($user && $user->is_active == 0) {
        throw ValidationException::withMessages([
            'email' => ['Akun anda sedang dinonaktifkan.']
        ]);
    }

    throw ValidationException::withMessages([
        'email' => [trans('auth.failed')],
    ]);
}

}
