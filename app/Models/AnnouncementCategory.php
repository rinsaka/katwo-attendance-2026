<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnnouncementCategory extends Model
{
    // One to Many の One 側
    // public function announcements()  // N+1 問題発生の可能性がある
    // {
    //     return $this->hasMany('App\Models\Announcement');
    // }

    /*
     * 公開中だけを取得
     */
    public function publishedAnnouncements()
    {
        return $this->hasMany(Announcement::class)
            ->published();
    }

    /*
     * 公開終了だけを取得
     */
    public function closedAnnouncements()
    {
        return $this->hasMany(Announcement::class)
            ->closed();
    }

    /*
     * 未公開だけを取得
     */
    public function preparingAnnouncements()
    {
        return $this->hasMany(Announcement::class)
            ->preparing();
    }

    /*
     * 公開終了していないもの
     */
    public function notClosedAnnouncements()
    {
        return $this->hasMany(Announcement::class)
            ->notClosed();
    }
}
