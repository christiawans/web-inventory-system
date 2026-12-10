<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'org_name',
        'org_address',
        'org_phone',
        'org_email',
        'low_stock_alert_enabled',
        'expired_warning_days',
        'session_timeout_minutes',
    ];

    protected function casts(): array
    {
        return [
            'low_stock_alert_enabled' => 'boolean',
            'expired_warning_days' => 'integer',
            'session_timeout_minutes' => 'integer',
        ];
    }
}
