<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Harune',
            'email' => 'harune@gmail.com',
            'password' => Hash::make('harune12345'),
            'role_id' => 2
        ]);

          User::create([
            'name' => 'Nao',
            'email' => 'nao@gmail.com',
            'password' => Hash::make('nao12345'),
            'role_id' => 2
        ]);

          User::create([
            'name' => 'Asumi',
            'email' => 'asumi@gmail.com',
            'password' => Hash::make('asumi12345'),
            'role_id' => 2
        ]);

          User::create([
            'name' => 'Hossy',
            'email' => 'hossy@gmail.com',
            'password' => Hash::make('hossy12345'),
            'role_id' => 2
        ]);
          User::create([
            'name' => 'Ed',
            'email' => 'ed@gmail.com',
            'password' => Hash::make('edd12345'),
            'role_id' => 2
        ]);

          User::create([
            'name' => 'Wajeeh',
            'email' => 'wajeeh@gmail.com',
            'password' => Hash::make('wajeeh12345'),
            'role_id' => 2
        ]);
    }
}
