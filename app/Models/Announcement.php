<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $appends = [
        'status',           // 公開状態
        'status_label',
    ];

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

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'published' => '公開中',
            'closed' => '公開終了',
            'preparing' => '未公開',
            default => '不明',
        };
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

    /*
     * 公開中だけを取得
     */
    public function scopePublished($query)
    {
        return $query
            ->where(function ($query) {
                $query->whereNull('starts_at')
                        ->orWhere('starts_at', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('ends_at')
                        ->orWhere('ends_at', '>=', now());
            });
    }

    /*
     * 公開終了だけを取得
     */
    public function scopeClosed($query)
    {
        return $query->where('ends_at', '<', now());
    }

    /*
     * 未公開だけを取得
     */
    public function scopePreparing($query)
    {
        return $query->where('starts_at', '>', now());
    }

    /*
     * 公開終了していないもの
     */
    public function scopeNotClosed($query)
    {
        return $query
            ->where(function ($query) {
                $query->whereNull('ends_at')
                    ->orWhere('ends_at', '>=', now());
            });
    }
}
