<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class RolesAndUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create(['name' => 'all']);
        Role::create(['name' => 'estate_user']);

        $u1 = User::create([
            'name' => 'Admin All',
            'email' => 'adminall@example.com',
            'password' => bcrypt('password'),
            'estate' => 'all'
        ]);
        $u1->assignRole('all');

        $u2 = User::create([
            'name' => 'User Mulau',
            'email' => 'mulau@example.com',
            'password' => bcrypt('password'),
            'estate' => 'mulau'
        ]);
        $u2->assignRole('estate_user');
    }
}
