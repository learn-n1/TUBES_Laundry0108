<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\MassPrunable;

class ActivityLog extends Model
{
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

    public static function record(string $action, string $module, string $description): void
    {
        $user = auth()->user();

        if (! $user || strtolower($user->role) !== 'karyawan') {
            return;
        }

        static::create([
            'user_id' => $user->id,
            'action' => $action,
            'module' => $module,
            'description' => $description,
        ]);
    }
}