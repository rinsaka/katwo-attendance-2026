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
}
