<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; 
use App\Models\User; 

class UsuarioApiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $user = User::where('email', 'admin.api')->first();
       if(!$user) {
            $user = new User();
       }
       $user->name= 'Admin de Practica'; 
       $user->email= 'admin.api'; 
       $user->username= 'admin';
       $user->password= Hash::make('12345678');
       $user->save();
    }
}
