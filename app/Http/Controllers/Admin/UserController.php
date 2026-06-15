<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JabatanProdi;
use App\Models\ProgramStudi;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::with(['role', 'programStudi']);

        if ($request->filled('role')) {
            $query->whereHas('role', fn($q) => $q->where('name', $request->role));
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(fn($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('nomor_induk', 'like', "%{$search}%"));
        }

        $users = $query->orderBy('name')->paginate(15)->withQueryString();
        $roles = Role::all();

        return view('admin.user.index', compact('users', 'roles'));
    }

    public function create(): View
    {
        $roles = Role::all();
        $prodiList = ProgramStudi::orderBy('nama_prodi')->get();

        return view('admin.user.create', compact('roles', 'prodiList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nomor_induk' => ['required', 'string', 'max:10', 'unique:users,nomor_induk'],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role_id' => ['required', 'exists:roles,id'],
            'kode_prodi' => ['nullable', 'exists:program_studi,kode_prodi'],
            'status' => ['required', 'in:aktif,tidak_aktif'],
        ]);

        $user = User::create([
            'nomor_induk' => $validated['nomor_induk'],
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role_id' => $validated['role_id'],
            'kode_prodi' => $validated['kode_prodi'] ?? null,
            'status' => $validated['status'],
            'email_verified_at' => now(),
        ]);

        $this->syncJabatanProdi($user);

        return redirect()->route('admin.user.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        $roles = Role::all();
        $prodiList = ProgramStudi::orderBy('nama_prodi')->get();

        return view('admin.user.edit', compact('user', 'roles', 'prodiList'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'nomor_induk' => ['required', 'string', 'max:10', 'unique:users,nomor_induk,' . $user->id],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'string', 'min:8'],
            'role_id' => ['required', 'exists:roles,id'],
            'kode_prodi' => ['nullable', 'exists:program_studi,kode_prodi'],
            'status' => ['required', 'in:aktif,tidak_aktif'],
        ]);

        $user->fill([
            'nomor_induk' => $validated['nomor_induk'],
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role_id' => $validated['role_id'],
            'kode_prodi' => $validated['kode_prodi'] ?? null,
            'status' => $validated['status'],
        ]);

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        $this->syncJabatanProdi($user);

        return redirect()->route('admin.user.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.user.index')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($user->pengajuan()->exists()) {
            return redirect()->route('admin.user.index')->with('error', 'User tidak dapat dihapus karena memiliki riwayat pengajuan.');
        }

        $user->jabatanProdi()->delete();
        $user->delete();

        return redirect()->route('admin.user.index')->with('success', 'User berhasil dihapus.');
    }

    private function syncJabatanProdi(User $user): void
    {
        $roleName = $user->role?->name;
        $jabatanRoles = ['kaprodi', 'manajer_operasional', 'tata_usaha'];

        if (!in_array($roleName, $jabatanRoles, true)) {
            $user->jabatanProdi()
                ->whereNull('tanggal_selesai')
                ->update(['tanggal_selesai' => now(), 'status' => 'tidak_aktif']);

            return;
        }

        $kodeProdiList = $roleName === 'manajer_operasional'
            ? ['IF', 'SI']
            : array_filter([$user->kode_prodi]);

        $user->jabatanProdi()
            ->whereNull('tanggal_selesai')
            ->where(function ($q) use ($roleName, $kodeProdiList) {
                $q->where('jabatan', '!=', $roleName)
                    ->orWhereNotIn('kode_prodi', $kodeProdiList);
            })
            ->update(['tanggal_selesai' => now(), 'status' => 'tidak_aktif']);

        // Buat/aktifkan jabatan sesuai kondisi saat ini
        foreach ($kodeProdiList as $kodeProdi) {
            JabatanProdi::updateOrCreate(
                ['user_id' => $user->id, 'kode_prodi' => $kodeProdi, 'jabatan' => $roleName, 'tanggal_selesai' => null],
                ['tanggal_mulai' => now(), 'status' => 'aktif']
            );
        }
    }
}
