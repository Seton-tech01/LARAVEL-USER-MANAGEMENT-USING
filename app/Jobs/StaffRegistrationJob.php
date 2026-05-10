<?php

namespace App\Jobs;

use App\Models\Admin\Admin;
use App\Models\Setup\SetupCounter;
use Spatie\Permission\Models\Role;
use App\Services\Cache\ClearCacheService;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Services\Cache\LogActivitiesService;

class StaffRegistrationJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected array $data,
        protected string $admin
    ){ }

    // Execute the job.
    public function handle(): void
    {
        $staffId = SetupCounter::generateCustomId('STAFF');
        $staff= Admin::create([
            'staff_id'      => $staffId,
            'title_id'      => $this->data['titleId'],
            'first_name'    => strtoupper($this->data['firstName']),
            'middle_name'   => strtoupper($this->data['middleName']),
            'last_name'     => strtoupper($this->data['lastName']),
            'gender_id'     => $this->data['genderId'],
            'email' => strtolower($this->data['emailAddress']),
            'phone_number'  => $this->data['mobileNumber'],
            'home_address'  => strtoupper($this->data['homeAddress']),
            'created_by'    => $this->admin,
            'password'      => $staffId,
        ]);
        $role = Role::findById($this->data['roleId'], 'admin');
        $staff->assignRole($role);
        
        ClearCacheService::clearListCache('staff_list');
        LogActivitiesService::logActivity(
            'Staff Registration',
            'The administrator successfully completed the registration process, 
            resulting in the creation of a new account within the system with STAFFID: ' . $staffId . '.',
            $this->admin
            );

    }
}
