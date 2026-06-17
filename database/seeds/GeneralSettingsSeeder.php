<?php

use Illuminate\Database\Seeder;
use App\Models\GeneralSettings;

class GeneralSettingsSeeder extends Seeder
{
    public function run()
    {
        GeneralSettings::updateOrCreate(['id' => 1], [
            'title' => 'Eshoper News',
            'address' => 'A.H. Tower (5th Floor), H# G-71, Alokar Mor, Ghoramara Rajshahi, 6100',
            'email_address' => 'info@eshoper.com.bd',
            'mobile' => '+8809648156710',
            'copyright_text' => 'Copyright © ' . date('Y') . ' Eshoper.com.bd - All rights reserved.',
            'from_email' => 'info@eshoper.com.bd',
            'from_name' => 'Eshoper News',
            'time_zone' => 'Asia/Dhaka',
        ]);
    }
}
