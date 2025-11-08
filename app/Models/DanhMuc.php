<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DanhMuc extends Model
{
    use HasFactory;

    protected $table = 'danh_mucs';

    protected $fillable = [
        'ten_danh_muc',
        'slug', 
        'mo_ta',
        'trang_thai'
    ];

    protected $casts = [
        'trang_thai' => 'boolean',
    ];

    // Relationship: Một danh mục có nhiều tin tức
    public function tinTucs()
    {
        return $this->hasMany(TinTuc::class, 'danh_muc_id');
    }

    // Scope: Chỉ lấy danh mục đang hoạt động
    public function scopeActive($query)
    {
        return $query->where('trang_thai', true);
    }
}
