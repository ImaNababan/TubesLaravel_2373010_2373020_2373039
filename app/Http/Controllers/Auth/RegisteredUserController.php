<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ProgramStudi;
use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        $programStudi = ProgramStudi::orderBy('nama_prodi')->get();

        return view('auth.register', compact('programStudi'));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nomor_induk' => ['required', 'string', 'max:10', 'unique:'.User::class],
            'name' => ['required', 'string', 'max:255'],
            'kode_prodi' => ['required', 'string', 'exists:program_studi,kode_prodi'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $mahasiswaRole = Role::where('name', 'mahasiswa')->firstOrFail();

        $user = User::create([
            'nomor_induk' => $request->nomor_induk,
            'name' => $request->name,
            'role_id' => $mahasiswaRole->id,
            'kode_prodi' => $request->kode_prodi,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
