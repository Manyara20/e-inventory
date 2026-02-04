<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class ReturnHistory extends Authenticatable
{
    use HasFactory;

    use Notifiable;
    protected $table = 'Return_Histories';
    protected $primaryKey = 'return_histories_id';
    public $timestamps = true;

    protected $fillable = [
        'product_id',
        'return_date',
        'staff_name',
        'KFS_number',
        'return_reason',
    ];

    public function products()
    {
        return $this->belongsTo(products::class, 'product_id', 'product_id');
    }
    public function assign()
    {
        return $this->belongsTo(assign::class, 'product_id', 'product_id');
    }
}
