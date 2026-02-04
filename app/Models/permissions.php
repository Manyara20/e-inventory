<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class permissions extends Authenticatable
{
    use HasFactory;
    use Notifiable;
    public $table = "permissions";
    protected $primaryKey = 'id';
    public $timestamps = true;
        /*
        * Important records to be filled
        */
    protected $fillable = [
        'name','guard_name','delete_status','user_id',
    ];
}