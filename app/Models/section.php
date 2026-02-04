<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class section extends Authenticatable
{
    use HasFactory;

    use Notifiable;
    protected $table = "Section";
    protected $primaryKey = 'section_id';
    public $timestamps = true;
    /*
     * Important records to be filled
     */

     protected $fillable = [
        'section_id','user_id', 'section_name','delete_section',
    ];


    protected $casts = [
        'attributes' => 'json',
    ];
}
