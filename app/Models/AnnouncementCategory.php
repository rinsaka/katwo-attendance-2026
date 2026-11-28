<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnnouncementCategory extends Model
{
    // One to Many の One 側
    public function announcements()
    {
        return $this->hasMany('App\Models\Announcement');
    }
}
