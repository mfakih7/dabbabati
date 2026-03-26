<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'description',
        'image_path',
        'event_date',
        'location_text',
        'status',
        'moderation_note',
    ];

    protected $casts = [
        'event_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function likes(): HasMany
    {
        return $this->hasMany(Like::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function likesCount(): int
    {
        return $this->relationLoaded('likes') ? $this->likes->count() : $this->likes()->count();
    }

    public function commentsCount(): int
    {
        return $this->relationLoaded('comments') ? $this->comments->count() : $this->comments()->count();
    }
}
