<?php

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $permissions = [
            'menu_management',
            'menu_permission',
            'menu_role',
            'menu_pengguna',
            'menu_divisi',
            'menu_user',
            'menu_userlogin',
            'menu_dasboard_CB',
            'menu_kontrabon',
            'menu_laporan',
            'menu_management_permission_access',
            'menu_management_user_access',
            'menu_kontrabon_access',
            'menu_acc_CB',
            'menu_CB_komplit',
            'tambah_contrabon',
            'acc_direktur',
            'acc_manager',
            'bayar_invoice',
            'edit_invoice',
            'menu_download',
            'menu_profile',
            'tolak',
            'terima_teruskan',
            'split',
            'batal_kontrabon',
            'add_additional',
            'setstatus',
            'menu_except_purchasing',
            'menu_vendoremail',
            'create_unit',
            'read_unit',
            'update_unit',
            'delete_unit',
            'create_distributor',
            'read_distributor',
            'update_distributor',
            'delete_distributor',
            'create_delivery',
            'read_top',
            'menu_top',
            'create_top',
            'menu_company',
            'menu_ekspedisi',
            'menu_arlist',
            'create_arlist',
            'read_arlist',
            'update_arlist',
            'delete_arlist',
        ];

        foreach ($permissions as $permission) {

           Permission::FirstOrcreate(['name' => $permission]);
        }
    }
}
