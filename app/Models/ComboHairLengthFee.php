<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ComboHairLengthFee extends Model
{
    use HasFactory;

    protected $fillable = [
        'combo_id',
        'length_range',
        'fee',
    ];

    public function combo()
    {
        return $this->belongsTo(ServiceCombo::class, 'combo_id');
    }
}
