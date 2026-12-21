<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    public const STATUSES = ['todo' => 'Todo', 'doing' => 'Doing', 'done' => 'Done'];

    public const PRIORITIES = ['normal' => 'Not urgent', 'urgent' => 'Urgent'];

    protected $fillable = ['title', 'body', 'status', 'user_id', 'assigned_by', 'priority', 'seen_at'];

    protected function casts(): array
    {
        return ['seen_at' => 'datetime'];
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Bosses see every task; employees see only the ones assigned to them.
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return $user->isBoss() ? $query : $query->where('user_id', $user->id);
    }

    // True when the logged-in assignee has not opened this task yet.
    public function isNewFor(User $user): bool
    {
        return $this->user_id === $user->id && $this->seen_at === null;
    }
}
