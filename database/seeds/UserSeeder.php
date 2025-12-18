<?php

use App\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user = User::where('name', 'Admin')->exists();
        if (!$user) {
            $user = User::create([
                'name' => 'Admin',
                'email' => 'admin@admin.com',
                'ischangepwd' => 0,
                'id_divisi' => 1,
                'nik' => '000',
                'isadmin' => 1,
                'password' => bcrypt('admin'),
            ]);
        }

        $role = Role::where('name', 'admin')->first();
        if (is_null($role)) {
            $role = Role::create(['name' => 'admin']);
        }
        $permission = Permission::pluck('id')->toArray();
        $role->syncPermissions($permission);
        $user->assignRole('admin');
    }
}
