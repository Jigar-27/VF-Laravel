<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VarshaFashionSeeder extends Seeder
{
    public function run(): void
    {
        // Super admin only
        DB::table('user')->insert([
            ['u_id' => 1, 'name' => 'jigar', 'mobile_no' => '9327803278', 'password' => 'jj@99', 'role' => '1'],
        ]);
    }
}
