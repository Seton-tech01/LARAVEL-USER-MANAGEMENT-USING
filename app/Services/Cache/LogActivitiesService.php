<?php

namespace App\Services\Cache;

use App\Models\Setup\SetupLogActivity;
use Jenssegers\Agent\Agent;



class LogActivitiesService
{
    // Log user activities into the database.
    public static function logActivity(
        $action, 
        $description, 
        $performedBy, 
        $userType = 'admin', 
        ):void
    {

SetupLogActivity::create([
    'action' => $action,
    'description' => $description,
    'performed_by' => $performedBy,
    'user_type' => $userType,
    'ip_address' => request()->ip(),
    'device_model' => request()->header('User-Agent'),
    'browser_name' => (new Agent())->platform()
]);
    }
}