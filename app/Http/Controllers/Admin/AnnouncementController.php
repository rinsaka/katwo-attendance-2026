<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Announcement;
use App\Models\AnnouncementCategory;

class AnnouncementController extends Controller
{
    public function index()
    {
        // $announcements = Announcement::get();
        // dd($announcements);
        $categories = AnnouncementCategory::orderBy('sort_order')->get();
        // foreach($categories as $category) {
        //     dd($categories, $category->announcements);
        // }
        // dd($categories);
        return view('admin.announcement.index')
            ->with('categories', $categories);
    }
}
