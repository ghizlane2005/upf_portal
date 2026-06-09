<?php

namespace App\Traits;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

trait LogsActivity
{
    protected function logActivity(string $action, ?Model $model = null, array $properties = []): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'auditable_type' => $model ? $model::class : null,
            'auditable_id' => $model?->getKey(),
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'properties' => $properties ?: null,
        ]);
    }
}
