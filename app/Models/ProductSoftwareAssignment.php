<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class ProductSoftwareAssignment extends Authenticatable
{
    use HasFactory;
    use Notifiable;
    protected $table = "product_software_assignments";
    protected $primaryKey = 'assign_softwareproduct_id'; // ✅ Custom key name
    public $timestamps = true;
    


    

    protected $fillable = [
        'product_id',
        'product_serial_no',
        'software_products_id',
        'license_key',
        'assigned_by',
        'assigned_date',
        'remarks',
        'status',
        'user_id',
    ];

    public function product()
    {
        return $this->belongsTo(products::class, 'product_id', 'product_id');
    }

    public function software()
    {
        return $this->belongsTo(SoftwareProduct::class, 'software_products_id', 'software_products_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

}
