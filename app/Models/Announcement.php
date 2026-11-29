<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $appends = ['status'];  // 公開状態

    public function getStatusAttribute(): string
    {
        if ($this->starts_at && now()->lt($this->starts_at)) {
            return 'preparing';
        }

        if ($this->ends_at && now()->gt($this->ends_at)) {
            return 'closed';
        }
        return 'published';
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
