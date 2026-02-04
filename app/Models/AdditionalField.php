<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class AdditionalField extends Authenticatable
{
    use HasFactory;
    use Notifiable;

    // The table associated with the model.
    protected $table = 'additional_fields';
    protected $primaryKey = 'additional_field_id';
    public $incrementing = true;
    protected $keyType = 'int';


    protected $fillable = [
        'category_id',
        'user_id',
        'label',
        'type',
        'name',
        'placeholder',
        'delete_status'
    ];

    // The attributes that should be cast to native types.
    protected $casts = [
        'category_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Define the relationship with the Category model.
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }
}
