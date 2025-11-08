<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TinTuc extends Model
{
    use HasFactory;

    protected $table = 'tin_tucs';
    protected $fillable = ['danh_muc_id', 'tieude', 'tomtat', 'noidung', 'hinhanh', 'ngaydang'];

    // Relationship: Tin tức thuộc về một danh mục
    public function danhMuc()
    {
        return $this->belongsTo(DanhMuc::class, 'danh_muc_id');
    }

    // Scope: Lọc theo danh mục
    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('danh_muc_id', $categoryId);
    }
}