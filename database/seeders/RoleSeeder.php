<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;

class RoleSeeder extends Seeder
{
    public function run()
    {
        $roles = ['Admin', 'Pegawai', 'Kepala Ruangan', 'Direktur', 'Kabag', 'Staf Direksi'];
        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }

        $user = User::find(1);
        if ($user) {
            $user->assignRole('Admin');
        }
    }
}
