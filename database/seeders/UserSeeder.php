<?php

namespace Database\Seeders;

use App\Models\User;                                     
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([                                   
            'name'     => 'Admin Olahraga',              
            'email'    => 'admin@gmail.com',             
            'password' => 'adminolahraga',               
            'role'     => 'admin',                       
        ]);

        User::create([                                   
            'name'     => 'M. Desta Permana Nugraha',   
            'email'    => 'desta@gmail.com',             
            'password' => 'desta123',                  
            'role'     => 'user',                        
        ]);
    }
}