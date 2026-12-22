<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    use MassPrunable;

    protected $fillable = [
        'user_id',
        'action',
        'module',
        'description',
    ];

    public function prunable(): Builder
    {
        return static::where('created_at', '<=', now()->subMonths(6));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function record(string $action, string $module, string $description, ?int $userId = null): void
    {
        $actorId = $userId ?? auth()->id();

        if (! $actorId) {
            return;
        }

        static::create([
            'user_id' => $actorId,
            'action' => $action,
            'module' => $module,
            'description' => $description,
        ]);
    }
}