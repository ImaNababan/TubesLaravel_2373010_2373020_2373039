<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        collect([
            ['name' => 'mahasiswa', 'description' => 'Mahasiswa'],
            ['name' => 'kaprodi', 'description' => 'Ketua Program Studi'],
            ['name' => 'manajer_operasional', 'description' => 'Manajer Operasional'],
            ['name' => 'tata_usaha', 'description' => 'Tata Usaha'],
        ])->each(fn ($role) => Role::updateOrCreate(['name' => $role['name']], $role));
    }
}
