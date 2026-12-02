<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Announcement;
use App\Models\AnnouncementCategory;
use Carbon\Carbon;

class AnnouncementController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status', 'not_closed');

        $relation = match ($status) {
            'published'  => 'publishedAnnouncements',
            'preparing'  => 'preparingAnnouncements',
            'closed'     => 'closedAnnouncements',
            default      => 'notClosedAnnouncements',
        };

        $categories = AnnouncementCategory::with($relation)
            ->orderBy('sort_order')
            ->get();

        return view('admin.announcement.index')
            ->with('categories', $categories)
            ->with('status', $status)
            ->with('relation', $relation);
    }

    public function create()
    {
        $categories = AnnouncementCategory::orderBy('sort_order')->get();
        return view('admin.announcement.create')
            ->with('categories', $categories);
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => ['required', 'exists:announcement_categories,id'],
            'announcement' => ['required', 'max:300'],
            'url' => ['nullable', 'url'],
        ]);

        $request->validate([
            'starts_at' => ['nullable', 'date'],
            'ends_at' => [
                'nullable',
                'date',
                'after_or_equal:starts_at',
            ],
        ], [
            'ends_at.after_or_equal' => '公開終了日は公開開始日以降の日付を指定してください。',
        ]);

        $announcement = new Announcement();
        $announcement->announcement_category_id = $request->category_id;
        $announcement->announcement = $request->announcement;
        $announcement->url = $request->url;
        $announcement->starts_at = $request->starts_at;
        $announcement->ends_at = $request->ends_at;
        $announcement->save();

        // return redirect('/admin/announcement/')
        //     ->with('success', "お知らせを追加しました");
        return redirect()
                ->route('admin.announcement')
                ->with('success', "お知らせを追加しました");
    }

    public function edit($an_id)
    {
        $announcement = Announcement::where('id', '=', $an_id)->first();
        if(!$announcement) {
            // return redirect('/admin/announcement')->with('error', "お知らせがありません");
            return redirect()
                    ->route('admin.announcement')
                    ->with('error', "お知らせがありません");
        }
        $categories = AnnouncementCategory::orderBy('sort_order')->get();
        return view('admin.announcement.edit')
            ->with('categories', $categories)
            ->with('announcement', $announcement);
    }

    public function update(Request $request)
    {
        $request->validate([
            'category_id' => ['required', 'exists:announcement_categories,id'],
            'announcement' => ['required', 'max:300'],
            'url' => ['nullable', 'url'],
        ]);

        $request->validate([
            'starts_at' => ['nullable', 'date'],
            'ends_at' => [
                'nullable',
                'date',
                'after_or_equal:starts_at',
            ],
        ], [
            'ends_at.after_or_equal' => '公開終了日は公開開始日以降の日付を指定してください。',
        ]);

        $announcement = Announcement::where('id', '=', $request->an_id)->first();
        if (!$announcement) {
            // リダイレクトの書き方は(3) で統一する
            // 書き方 (1)
            // return redirect('/admin/announcement/')->with('error', "お知らせがありません");
            // 書き方 (2)
            // return redirect(route('admin.announcement'))->with('error', "お知らせがありません");
            // 書き方 (3)
            return redirect()
                    ->route('admin.announcement')
                    ->with('error', "お知らせがありません");
        }

        $announcement->announcement_category_id = $request->category_id;
        $announcement->announcement = $request->announcement;
        $announcement->url = $request->url;

        if ($request->starts_at) {
            $announcement->starts_at = Carbon::parse($request->starts_at)->startOfDay();
        } else {
            $announcement->starts_at = null;
        }

        if ($request->ends_at) {
            $announcement->ends_at = Carbon::parse($request->ends_at)->endOfDay();
        } else {
            $announcement->ends_at = null;
        }
        $announcement->save();

        return redirect()
            ->route('admin.announcement')
            ->with('success', "お知らせを更新しました");
    }

    public function confirm_delete(Request $request)
    {
        $announcement = Announcement::where('id', '=', $request->an_id)->first();
        if (!$announcement) {
            // return redirect('/admin/announcement/')->with('error', "お知らせがありません");
            return redirect()
                    ->route('admin.announcement')
                    ->with('error', "お知らせがありません");
        }
        return view('admin.announcement.delete')
                    ->with('announcement', $announcement);
    }

    public function destroy(Request $request)
    {
        $announcement = Announcement::where('id', '=', $request->an_id)->first();
        if (!$announcement) {
            // return redirect('/admin/announcement/')->with('error', "お知らせがありません");
            return redirect()
                    ->route('admin.announcement')
                    ->with('error', "お知らせがありません");
        }
        $announcement->delete();
        // return redirect('/admin/announcement/')->with('success', "お知らせを削除しました");
        return redirect()
                    ->route('admin.announcement')
                    ->with('success', "お知らせを削除しました");
    }
}
