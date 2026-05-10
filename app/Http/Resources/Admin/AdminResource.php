<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminResource extends JsonResource
{
    // Transform the resource into an array.
    public function toArray(Request $request): array
     {
       
        return [
            'staffId' => $this->staff_id,
            'firstName' => $this->first_name,
            'middleName' => $this->middle_name,
            'lastName' => $this->last_name,
            'email' => $this->email,
            'phoneNumber' => $this->phone_number,
            'homeAddress' => $this->home_address,
            'gender' => [
                'genderId' => $this->gender_id,
                'genderName' => $this->gender?->gender_name
            ],
            'title' => [
                'titleId' => $this->title_id,
                'titleName' => $this->title?->title_name
            ],
             'status' => [
                'statusId' => $this->status_id,
                'statusName' => $this->status?->status_name
             ],
             'passport' => [
                'passportUrl' => $this->profile_pix ? Storage::url("passports/staffPictures/{$this->profile_pix}") : null
            ],
        ];
    }
}
