<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class SoftwareProduct extends Authenticatable
{
    use HasFactory;
    use Notifiable;
    protected $table = "software_products";
    protected $primaryKey = 'software_products_id';
    public $timestamps = true;

    protected $fillable = [
        'user_id', 'software_name', 'version', 'license_type', 
        'license_key', 'num_licenses', 'total_licenses', 'expiry_date', 'renewal_date',
        'vendor', 'installation_date', 'category', 
        'compliance_info', 'delete_status'
    ];

    // Optional: Relationship with User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
