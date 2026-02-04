<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Category extends Authenticatable
{
    use HasFactory;
    use Notifiable;

    protected $table = "categories";
    protected $primaryKey = 'category_id';
    protected $fillable = [
        'category_name', 
        'delete_status', 
        'user_id'
    ];

    // public function makes()
    // {
    //     return $this->hasMany(Make::class, 'category_id', 'category_id');
    // }

    public function DeviceModel()
    {
        return $this->hasMany(DeviceModel::class, 'category_id', 'category_id');
    }
    public function makes()
    {
        return $this->hasMany(Make::class, 'category_id', 'category_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    // Relationship with AdditionalField model
    public function additionalFields()
    {
        return $this->hasMany(AdditionalField::class, 'category_id', 'category_id');
    }

    public function products()
    {
        return $this->hasMany(products::class, 'category_id', 'category_id');
    }
}
