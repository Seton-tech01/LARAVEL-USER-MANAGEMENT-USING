<?php

namespace App\Jobs;

use App\Models\User\User;
use App\Services\Cache\ClearCacheService;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Services\Cache\LogActivitiesService;

class UserRegistrationJob implements ShouldQueue
{
    use Queueable;

    // Create a new job instance.
    public function __construct(
        protected string $userId,
        protected array $data,
        protected string $admin
    )
    {}

    //Execute the job.
    public function handle(): void
    {
         User::create([
            'user_id' => $this->userId,
            'title_id' =>  $this->data['titleId'],
            'first_name' => strtoupper($this->data['firstName']),
            'middle_name' => strtoupper($this->data['middleName']),
            'last_name' => strtoupper($this->data['lastName']),
            'gender_id' => $this->data['genderId'],
            'email' => strtolower($this->data['emailAddress']),
            'phone_number' => $this->data['mobileNumber'],
            'home_address' => strtoupper($this->data['homeAddress']),
            'password' => $this->userId,
            'created_by' => $this->admin
        ]);
         ClearCacheService::clearListCache('user_list');
         
        LogActivitiesService::logActivity(
        'User Registration',
        'The administrator successfully completed the registration process, 
        resulting in the creation of a new account within the system with USERID: ' . $this->userId . '.',
        $this->admin
        );

    }
}
