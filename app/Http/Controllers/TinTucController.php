<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TinTuc;
use App\Models\DanhMuc;

class TinTucController extends Controller
{
    public function index(Request $request)
    {
        $query = TinTuc::with('danhMuc');
        
        // Lọc theo danh mục
        if ($request->filled('danh_muc')) {
            $query->byCategory($request->danh_muc);
        }
        
        // Tìm kiếm theo tiêu đề (Bài tập 07)
        if ($request->filled('search')) {
            $query->where('tieude', 'LIKE', '%' . $request->search . '%');
        }
        
        $dsTin = $query->orderByDesc('ngaydang')
                      ->orderByDesc('id')
                      ->paginate(6) // Giảm xuống 6 để có phân trang
                      ->withQueryString();
                      
        // Lấy danh sách danh mục để hiển thị filter
        $danhMucs = DanhMuc::active()->get();
        
        return view('tintuc.index', compact('dsTin', 'danhMucs'));
    }
    
    public function show($id)
    {
        $tin = TinTuc::with('danhMuc')->findOrFail($id);
        return view('tintuc.chitiet', compact('tin'));
    }
    
    // Bài tập 06: Admin functions (chỉ giao diện)
    public function adminIndex()
    {
        $dsTin = TinTuc::with('danhMuc')->orderByDesc('created_at')->paginate(10);
        return view('admin.tintuc.index', compact('dsTin'));
    }
    
    public function adminCreate()
    {
        $danhMucs = DanhMuc::active()->get();
        return view('admin.tintuc.create', compact('danhMucs'));
    }
    
    public function adminEdit($id)
    {
        $tin = TinTuc::findOrFail($id);
        $danhMucs = DanhMuc::active()->get();
        return view('admin.tintuc.edit', compact('tin', 'danhMucs'));
    }
}
