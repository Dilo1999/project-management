<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Project extends Model
{
    use HasFactory;

    public const STATUS_OPTIONS = [
        'New',
        'On',
        'Pause',
        'Waiting For Approval',
        'Completed',
        'Ticked Task',
    ];

    // Used for Gantt bars, legends and status accents across the UI.
    public const STATUS_COLORS = [
        'New' => '#94A3B8',
        'On' => '#2563EB',
        'Pause' => '#F59E0B',
        'Waiting For Approval' => '#8B5CF6',
        'Completed' => '#10B981',
        'Ticked Task' => '#F43F5E',
    ];

    protected $fillable = [
        'user_id',
        'name',
        'assigned_to',
        'start_date',
        'end_date',
        'pending_extension_seconds',
        'status',
        'status_changed_at',
        'status_before_pause',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'pending_extension_seconds' => 'integer',
            'status_changed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function statusChanges(): HasMany
    {
        return $this->hasMany(ProjectStatusChange::class)->orderBy('changed_at');
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }
}
