<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
public function run(): void
    {
        Customer::create([
            'first_name' => 'John Joshua',
            'last_name'  => 'Mascarinas',
            'email'      => 'johnjoshuamascarinas@gmail.com',
            'phone'      => '09634491864'
        ]);

        Customer::create([
            'first_name' => 'Jong',
            'last_name'  => 'Kal',
            'email'      => 'mjongkal@gmail.com',
            'phone'      => '09451637246'
        ]);


    }
}
