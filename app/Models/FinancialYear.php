<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class FinancialYear extends Authenticatable
{
    use HasFactory;

    protected $table = "financial_years";
    protected $primaryKey = 'financial_id';

    protected $fillable = ['year_name', 'start_date', 'end_date', 'is_active', 'delete_status'];

    public static function activeYear()
    {
        return self::where('is_active', true)->first();
    }
}
