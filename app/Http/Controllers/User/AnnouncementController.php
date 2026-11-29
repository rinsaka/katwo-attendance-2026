<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\AnnouncementCategory;

class AnnouncementController extends Controller
{
    public function index()
    {
        $categories = AnnouncementCategory::with('publishedAnnouncements')
                        ->orderBy('sort_order')
                        ->get();
        return view('announcement.index')
                    ->with('categories', $categories);
    }
}
