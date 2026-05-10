<?php

namespace App\Http\Resources\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    //Transform the resource into an array.
    public function toArray(Request $request): array
     {
        return [
            'userId' => $this->user_id,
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
            ]
        ];
    }
}
