<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
class regions extends Authenticatable
{
    use HasFactory;
    use Notifiable;
    public $table = "regions";
    protected $primaryKey = 'id';
    public $timestamps = true;
    /*
     * Important records to be filled
     */
    protected $fillable = [
       'id','conservancy','county','forest_station'
    ];
}
