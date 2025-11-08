<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HairLengthFee extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id',
        'length_range',
        'fee',
    ];

    // Liên kết ngược với dịch vụ
    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
