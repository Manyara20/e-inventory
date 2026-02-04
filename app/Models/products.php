<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class products extends Authenticatable
{
    use HasFactory;


    use Notifiable;
    protected $table = "products";
    protected $primaryKey = 'product_id';
    public $timestamps = true;
    /*
     * Important records to be filled
     */

     protected $fillable = [
        'product_id','user_id','category_id','make_id','model','serial_No','condition_status','price','purchase_date','Supplier_name','availability'
        // 'product_id','user_id','category_id','make_id','model','serial_No','condition_status','quantity','UOM','purchase_date','Can_be_Issued',
        // 'Can_be_Transferred','Can_be_Ordered','Supplier_name',
    ];


    protected $casts = [
        'attributes' => 'json',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assign()
    {
        return $this->hasMany(assign::class, 'product_id');
    }

    public function AssignHistory()
    {
        return $this->hasMany(AssignHistory::class, 'product_id');
    }
    
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }

    public function make()
    {
        return $this->belongsTo(Make::class, 'make_id', 'make_id');
    }

    public function additionalFieldsData()
    {
        return $this->hasOne(AdditionalFieldsData::class, 'product_id', 'product_id');
    }
    public function ReturnHistory()
    {
        return $this->hasMany(ReturnHistory::class, 'product_id', 'product_id');
    }

}
