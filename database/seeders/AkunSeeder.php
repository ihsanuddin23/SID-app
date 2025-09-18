<?php

namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AkunSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $user = [
            [
                'username'=>'superadmin',
                'name'=>'Pemdes Cikedokan',
                'email'=>'SuperAdmin@gmail.com',
                'level'=>'super-admin',
                'password'=>Hash::make('admin123')
            ],
            [
                'username'=>'ABDUL AZIZ',
                'name'=>'Pemdes Cikedokan',
                'email'=>'abdulaziz1304@gmail.com',
                'level'=>'super-admin',
                'password'=>Hash::make('abdulaziz1304')
            ],
            [
                'username'=>'SUDARMO ATMAJA',
                'name'=>'Pemdes Cikedokan',
                'email'=>'sudarmoatmaja1304@gmail.com',
                'level'=>'super-admin',
                'password'=>Hash::make('sudarmoatmaja1304')
            ],
            [
                'username'=>'admin',
                'name'=>'admin',
                'email'=>'admin@gmail.com',
                'level'=>'admin',
                'password'=>Hash::make('123456')
            ],
        ];

        foreach ($user as $key => $value) {
            User::create($value);
        }
    }
}