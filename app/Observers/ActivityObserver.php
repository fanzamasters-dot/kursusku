<?php

namespace App\Observers;

use App\Models\ActivityLog;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

/**
 * Mencatat Audit Log SECARA OTOMATIS setiap kali Course / Participant / Enrollment
 * dibuat, diubah, atau dihapus (event Eloquent). Tidak perlu memanggil apa pun di controller.
 */
class ActivityObserver
{
    public function created(Model $model): void
    {
        $this->log('CREATE', $model);
    }

    public function updated(Model $model): void
    {
        $this->log('UPDATE', $model);
    }

    public function deleted(Model $model): void
    {
        $this->log('DELETE', $model);
    }

    private function log(string $action, Model $model): void
    {
        $user = Auth::user();
        [$module, $description] = $this->describe($action, $model);

        ActivityLog::create([
            'user_id'     => $user?->id,
            'user_name'   => $user?->name ?? 'Visitor / System',
            'role'        => $user?->role ?? 'visitor',
            'action'      => $action,
            'module'      => $module,
            'record_id'   => $model->getKey(),
            'description' => $description,
            'ip_address'  => request()->ip() ?? 'CLI',
            'created_at'  => now(),
        ]);
    }

    private function describe(string $action, Model $model): array
    {
        $verb = ['CREATE' => 'Menambah', 'UPDATE' => 'Memperbarui', 'DELETE' => 'Menghapus'][$action];

        if ($model instanceof Course) {
            $text = "{$verb} Course {$model->code} - {$model->name}";

            return ['Course', $text . $this->changedFields($action, $model) . '.'];
        }

        if ($model instanceof Participant) {
            $text = "{$verb} participant {$model->name}";

            return ['Participant', $text . $this->changedFields($action, $model) . '.'];
        }

        if ($model instanceof Enrollment) {
            $participant = $model->participant?->name ?? ('#' . $model->participant_id);
            $course = $model->course?->name ?? ('#' . $model->course_id);

            $text = match ($action) {
                'CREATE' => "Mendaftarkan {$participant} ke Course {$course}",
                'UPDATE' => "Memperbarui enrollment {$participant} pada Course {$course}",
                default  => "Menghapus enrollment {$participant} dari Course {$course}",
            };

            return ['Enrollment', $text . '.'];
        }

        return [class_basename($model), "{$verb} data."];
    }

    // Untuk UPDATE: tampilkan kolom apa saja yang berubah
    private function changedFields(string $action, Model $model): string
    {
        if ($action !== 'UPDATE') {
            return '';
        }

        $fields = array_keys(Arr::except($model->getChanges(), ['updated_at']));

        return $fields ? ' (kolom: ' . implode(', ', $fields) . ')' : '';
    }
}
