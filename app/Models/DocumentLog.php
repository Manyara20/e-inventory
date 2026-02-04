<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;


class DocumentLog extends Authenticatable
{
    use HasFactory;
    use Notifiable;
    protected $table = 'document_logs';
    protected $primaryKey = 'document_logs_id';
    public $timestamps = true;

    protected $fillable = [
        'product_id',
        'document_title',
        'document_type',
        'reason',
        'destination',
        'return_date',
        'remarks',
    ];

    public function products()
    {
        return $this->belongsTo(products::class, 'product_id', 'product_id');
    }
}
