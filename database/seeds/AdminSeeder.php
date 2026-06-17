<?php

use Illuminate\Database\Seeder;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    public function run()
    {
        Admin::updateOrCreate(['email' => 'info@eshoper.com.bd'], [
            'name' => 'Admin',
            'email' => 'info@eshoper.com.bd',
            'password' => bcrypt('admin123'),
            'phone' => '+8809648156710',
            'role_id' => 1,
            'verify' => 1,
        ]);
    }
}
