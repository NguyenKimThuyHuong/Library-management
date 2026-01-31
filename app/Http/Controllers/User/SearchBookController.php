<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Sach;

class SearchBookController extends Controller
{
    public function index(Request $request)
    {
        $query = Sach::with('danhMuc');

        // TASK 5: Filter only available books with stock > 0
        $query->where('soLuong', '>', 0)
              ->where('trangThai', 'available');

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function($q) use ($search) {
                $q->where('tenSach', 'like', "%{$search}%")
                  ->orWhere('tacGia', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('idDanhMuc', $request->category);
        }

        // Issue #3 fix: Pagination instead of get()
        $books = $query->orderBy('tenSach', 'asc')->paginate(12);

        // $categories is provided by View Composer
        return view('user.search-book-user', compact('books'));
    }
}
