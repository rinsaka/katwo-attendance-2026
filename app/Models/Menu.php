<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    // One to One
    public function activity()
    {
        return $this->belongsTo('App\Models\Activity');
    }

    public function isNew(): bool
    {
        return $this->created_at
            ->eq($this->updated_at)
            && $this->created_at
                ->gt(now()->subMinutes(config('const.NEW_THRESHOLD')));
    }

    public function isUpdated(): bool
    {
        return !$this->created_at->eq($this->updated_at)
            && $this->updated_at
                ->gt(now()->subMinutes(config('const.NEW_THRESHOLD')));
    }
}
