<?php

namespace Database\Seeders;

use App\Models\JabatanProdi;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roleIds = Role::pluck('id', 'name');
        $password = Hash::make('password');

        $users = [
            ['nomor_induk' => '2373010', 'name' => 'Mahasiswa Informatika', 'email' => 'mahasiswa.if@example.com', 'role' => 'mahasiswa', 'kode_prodi' => 'IF'],
            ['nomor_induk' => '2373030', 'name' => 'Mahasiswa Sistem Informasi', 'email' => 'mahasiswa.si@example.com', 'role' => 'mahasiswa', 'kode_prodi' => 'SI'],
            ['nomor_induk' => 'IFKAP', 'name' => 'Dr. Kaprodi Informatika', 'email' => 'kaprodi.if@example.com', 'role' => 'kaprodi', 'kode_prodi' => 'IF'],
            ['nomor_induk' => 'SIKAP', 'name' => 'Dr. Kaprodi Sistem Informasi', 'email' => 'kaprodi.si@example.com', 'role' => 'kaprodi', 'kode_prodi' => 'SI'],
            ['nomor_induk' => 'IFTU1', 'name' => 'TU Informatika', 'email' => 'tu.if@example.com', 'role' => 'tata_usaha', 'kode_prodi' => 'IF'],
            ['nomor_induk' => 'SITU1', 'name' => 'TU Sistem Informasi', 'email' => 'tu.si@example.com', 'role' => 'tata_usaha', 'kode_prodi' => 'SI'],
            ['nomor_induk' => 'ITMOP', 'name' => 'Manajer Operasional IT', 'email' => 'manajer.it@example.com', 'role' => 'manajer_operasional', 'kode_prodi' => 'IF'],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'nomor_induk' => $data['nomor_induk'],
                    'name' => $data['name'],
                    'role_id' => $roleIds[$data['role']],
                    'kode_prodi' => $data['kode_prodi'],
                    'password' => $password,
                    'status' => 'aktif',
                    'email_verified_at' => now(),
                ]
            );
        }

        foreach (User::with('role')->whereIn('kode_prodi', ['IF', 'SI'])->get() as $user) {
            if (! in_array($user->role->name, ['kaprodi', 'manajer_operasional', 'tata_usaha'], true)) {
                continue;
            }

            $kodeProdiList = $user->role->name === 'manajer_operasional'
                ? ['IF', 'SI']
                : [$user->kode_prodi];

            foreach ($kodeProdiList as $kodeProdi) {
                JabatanProdi::updateOrCreate(
                    ['user_id' => $user->id, 'kode_prodi' => $kodeProdi, 'jabatan' => $user->role->name],
                    ['tanggal_mulai' => now()->startOfYear(), 'tanggal_selesai' => null, 'status' => 'aktif']
                );
            }
        }
    }
}
