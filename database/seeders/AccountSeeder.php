<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'username'=>'admin',
            'name'=>'Admin Malindo',
            'email'=>'admin@malindoindonesia.com',
            'level'=>'admin',
            'password'=>Hash::make('malindo321')
        ]);
    }
}
