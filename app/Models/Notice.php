<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notice extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'category',
        'status',
        'is_pinned',
        'expires_at',
        'admin_id',
        'attachment_path',
    ];

    protected $casts = [
        'expires_at' => 'date',
        'is_pinned'  => 'boolean',
    ];

    // Uses admin_id FK — matches migration and NoticeController
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active')
                     ->where(fn($q) =>
                         $q->whereNull('expires_at')
                           ->orWhere('expires_at', '>=', now()));
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }
}