<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use Illuminate\Database\Seeder;

class SystemSettingSeeder extends Seeder
{
    public function run(): void
    {
        if (SystemSetting::count() === 0) {
            SystemSetting::create([
                'org_name' => 'Gudang Bahan Baku F&B Nusantara',
                'org_address' => 'Jl. Industri Kuliner No. 88, Jakarta Selatan',
                'org_phone' => '(021) 555-0188',
                'org_email' => 'gudang@fnb-nusantara.test',
                'low_stock_alert_enabled' => true,
                'expired_warning_days' => 7,
                'session_timeout_minutes' => 120,
            ]);
        }
    }
}
