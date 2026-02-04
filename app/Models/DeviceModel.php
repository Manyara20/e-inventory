<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class DeviceModel extends Authenticatable
{
    use HasFactory;
    use Notifiable;

    protected $table = "models";
    protected $primaryKey = 'model_id';
    protected $fillable = [
        'model_name', 
        'make_id', 
        'category_id', 
        'delete_status', 
        'user_id'
    ];

    public function make()
    {
        return $this->belongsTo(Make::class, 'make_id', 'make_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
