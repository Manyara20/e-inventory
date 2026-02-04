<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class SoftwareCategory extends Authenticatable
{

    use HasFactory;
    use Notifiable;
    protected $table = "software_categories";
    protected $primaryKey = 'softwarecategory_id';
    public $timestamps = true;

    protected $fillable = [
        'category_name',
        'description',
        'delete_status',
    ];
}
