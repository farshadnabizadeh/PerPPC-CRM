<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserPermissions;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        $admin = User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@demo.com',
            'password' => Hash::make('password'),
        ]);

        $admin->userPermissionsRules()->create([
            'rule'           => 'Admin',
            'permission_id'  => 15,
        ]);

        $editor = User::create([
            'name'     => 'Editor User',
            'email'    => 'editor@demo.com',
            'password' => Hash::make('password'),
        ]);

        $editor->userPermissionsRules()->create([
            'rule'           => 'Editor',
            'permission_id'  => 10,
        ]);

        $viewer = User::create([
            'name'     => 'Viewer User',
            'email'    => 'viewer@demo.com',
            'password' => Hash::make('password'),
        ]);

        $viewer->userPermissionsRules()->create([
            'rule'           => 'User',
            'permission_id'  => 0,
        ]);
    }
}
