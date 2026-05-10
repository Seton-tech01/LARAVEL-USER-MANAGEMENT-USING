<?php

namespace App\Models\Setup;

use Illuminate\Database\Eloquent\Model;

class SetupTitle extends Model
{
    protected $primaryKey = 'title_id';
    protected $fillable = ['title_name'];

     public function title()
    {
         return $this->hasMany(SetupTitle::class, 'title_id', 'title_id');
    }
}
