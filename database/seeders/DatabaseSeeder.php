<?php

namespace Database\Seeders;

use App\Models\{User, Dataset, Permintaan};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $akun = [];
        foreach (['admin' => 'admin', 'pemohon_1' => 'pemohon', 'pemohon_2' => 'pemohon'] as $nama => $role) {
            $akun[$nama] = User::forceCreate([
                'name' => $nama, 'email' => "$nama@example.test",
                'password' => 'password', 'role' => $role, // di-hash otomatis oleh cast
            ]);
        }

        $ds1 = Dataset::create(['kode' => 'DS01', 'nama' => 'Data Cuaca Pesisir']);
        $ds2 = Dataset::create(['kode' => 'DS02', 'nama' => 'Citra Mangrove']);

        foreach ([['AK01', 'pemohon_1', $ds1], ['AK02', 'pemohon_2', $ds2]] as [$kode, $nama, $ds]) {
            Permintaan::forceCreate([
                'kode' => $kode, 'user_id' => $akun[$nama]->id, 'dataset_id' => $ds->id,
                'catatan' => "Permintaan awal $kode", 'status' => 'menunggu',
            ]);
        }
    }
}