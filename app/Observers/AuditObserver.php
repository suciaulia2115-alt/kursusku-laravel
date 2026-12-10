<?php

namespace App\Observers;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditObserver
{
    public function created(Model $model): void
    {
        $this->record($model, 'CREATE');
    }

    public function updated(Model $model): void
    {
        $this->record($model, 'UPDATE');
    }

    public function deleted(Model $model): void
    {
        $this->record($model, 'DELETE');
    }

    private function record(Model $model, string $action): void
    {
        $user = Auth::user();

        $module = class_basename($model);

        $recordName = $model->name
            ?? $model->code
            ?? 'ID ' . $model->getKey();

        $description = match ($action) {
            'CREATE' => "Menambahkan {$module} {$recordName}",
            'UPDATE' => "Mengubah {$module} {$recordName}",
            'DELETE' => "Menghapus {$module} {$recordName}",
        };

        AuditLog::create([
            'user_id' => $user?->id,
            'user_name' => $user?->name ?? 'System',
            'role' => $user?->role ?? 'system',
            'action' => $action,
            'module' => $module,
            'record_id' => $model->getKey(),
            'description' => $description,
            'ip_address' => request()->ip(),
        ]);
    }
}
