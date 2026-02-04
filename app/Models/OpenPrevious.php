<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class OpenPrevious extends Authenticatable
{
    use HasFactory;
    use Notifiable;

    protected $table = 'open_previous';
    protected $primaryKey = 'open_previous_id';

    protected $fillable = [
        'financial_id',
        'closed_financial_id',
        'reason',
        'reopened_at',
    ];


    /**
     * Get the financial year that was reopened.
     */
    public function financialYear()
    {
        return $this->belongsTo(FinancialYear::class, 'financial_id', 'financial_id');
    }

    /**
     * Get the financial year that was closed.
     */
    public function closedFinancialYear()
    {
        return $this->belongsTo(FinancialYear::class, 'closed_financial_id', 'financial_id');
    }
}
