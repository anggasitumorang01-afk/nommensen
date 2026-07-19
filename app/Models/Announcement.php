<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class Announcement extends Model
{
    protected $fillable = [
        'title',
        'content',
        'users_id',
        'slug',
    ];

    protected static function booted()
    {
        static::creating(function ($announcement) {

            if (empty($announcement->slug)) {
                $announcement->slug = Str::slug($announcement->title);
            }

            if (empty($announcement->users_id) && Auth::check()) {
                $announcement->users_id = Auth::id();
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'users_id');
    }
}