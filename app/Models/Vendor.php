<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Vendor extends Authenticatable
{
    use HasFactory;
    use Notifiable;
    protected $table = "vendors";
    protected $primaryKey = 'vendor_id';
    public $timestamps = true;
    

    protected $fillable = [
        'vendor_name',
        'contact_person',
        'email',
        'phone',
        'website',
        'address',
        'delete_status',
    ];
}
