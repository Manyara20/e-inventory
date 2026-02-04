<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class AssignHistory extends Authenticatable
{
    use HasFactory;



    use Notifiable;
    protected $table = "Assign_History";
    protected $primaryKey = 'assign_history_id';
    public $timestamps = true;
    /*
     * Important records to be filled
     */

     protected $fillable = [
        'assign_id','user_id','product_id','staff_name','assign_date','KFS_number','conservancy','county','directorate_name','department_name','section_name',
        'unit_name','delete_status','transfer_reason','return_reason','reject_reason','status','old_created_at','old_updated_at'
    ];

    protected $casts = [
        'attributes' => 'json',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(products::class, 'product_id');
    }

    public function assign()
    {
        return $this->belongsTo(assign::class, 'assign_id');
    }
}
