<?php

namespace App\Models\Setup;

use Illuminate\Database\Eloquent\Model;

class SetupLogActivity extends Model
{
    protected $fillable = [
        'performed_by',
        'user_type',
        'action',
        'description',
        'ip_address',
        'browser_name',
        'device_model',
    ];
}
