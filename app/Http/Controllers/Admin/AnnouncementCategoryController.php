<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\AnnouncementCategory;

class AnnouncementCategoryController extends Controller
{
    public function index()
    {
        $categories = AnnouncementCategory::orderBy('sort_order')
                        ->get();
        // dd($categories);
        return view('admin.announcement_category.index')
            ->with('categories', $categories);
    }
}
