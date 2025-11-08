<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ComboImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'combo_id',
        'image_path',
        'is_main',
    ];

    /**
     * Quan hệ: mỗi ảnh thuộc về một combo.
     */
    public function combo()
    {
        return $this->belongsTo(ServiceCombo::class, 'combo_id');
    }
}
