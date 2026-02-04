<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class condition extends Authenticatable
{
    use HasFactory;


    use Notifiable;
    protected $table = "Condition";
    protected $primaryKey = 'id';
    public $timestamps = true;
    /*
     * Important records to be filled
     */

     protected $fillable = [
        'id','user_id', 'condition_name','delete_status',
    ];


    protected $casts = [
        'attributes' => 'json',
    ];
}
