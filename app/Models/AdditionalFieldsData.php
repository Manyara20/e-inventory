<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class AdditionalFieldsData extends Authenticatable
{
    use HasFactory;

    use Notifiable;
    protected $table = 'additional_fields_data';
    protected $primaryKey = 'afd_id';
    public $timestamps = true;
    

   
    protected $fillable = [
        'product_id',
        'data'
    ];

    protected $casts = [
        'data' => 'array',
    ];
    
    public function product()
    {
        return $this->belongsTo(products::class, 'product_id', 'product_id');
    }
}
