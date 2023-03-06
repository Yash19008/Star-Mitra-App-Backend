<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB; 

use Illuminate\Support\Facades\Hash; 

use Illuminate\Support\Str;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('users')->insert([    

            'full_name' => 'super admin',  
   
            'email_id' => 'admin@admin.com',   
            'mobile_number'=>'1234567890',
   
            'password' => Hash::make('123'),   
            'user_level'=>'1',
            'gender'=>'male'
   
         ]);    
    }
}
