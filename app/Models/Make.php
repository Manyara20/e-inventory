<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Make extends Authenticatable
{
    use HasFactory;
    use Notifiable;

    protected $table = "makes";
    protected $primaryKey = 'make_id';
    protected $fillable = [
        'make_name', 
        'delete_status', 
        'user_id', 
    ];

    // public function category()
    // {
    //     return $this->belongsTo(Category::class, 'category_id', 'category_id');
    // }

    public function models()
    {
        return $this->hasMany(DeviceModel::class, 'make_id', 'make_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function products()
    {
        return $this->hasMany(products::class, 'make_id', 'make_id');
    }
}
