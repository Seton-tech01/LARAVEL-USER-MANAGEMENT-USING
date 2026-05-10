<?php

namespace App\Models\Admin;

use App\Models\Setup\SetupTitle;
use App\Models\Setup\SetupGender;
use App\Models\Setup\SetupStatus;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Notifications\ResetPasswordNotification;


class Admin extends Authenticatable
{
    use HasApiTokens, HasRoles, Notifiable;
    
    const DEFAULT_PASSPORT = 'default.png';
    protected $table = 'staff';
    protected $primaryKey = 'staff_id'; 
    public $incrementing = false; 
    protected $keyType = 'string';
    protected $fillable = [
        'staff_id',
        'title_id',
        'first_name',
        'middle_name',
        'last_name',
        'gender_id',
        'email',
        'phone_number',
        'home_address',
        'password',
        'profile_pix',
        'status_id',
        'created_by',
        'updated_by',
        'last_login_at',
    ]; 
    protected $hidden = ['password'];
    protected $casts = [ 'password' => 'hashed'];


    
    public function status()
    {
        return $this->belongsTo(SetupStatus::class, 'status_id', 'status_id');
    }

    public function gender()
    {
        return $this->belongsTo(SetupGender::class, 'gender_id', 'gender_id');
    }

    public function title()
    {
        return $this->belongsTo(SetupTitle::class, 'title_id', 'title_id');
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordNotification($token));
    }
     

}
